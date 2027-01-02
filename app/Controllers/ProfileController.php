<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\PaymentCardModel;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    /** Halaman tujuan setelah menyimpan. Diganti di Admin\AdminProfileController. */
    protected string $page = 'profile';

    protected function userId(): int
    {
        return (int) session()->get('user_id');
    }

    public function index()
    {
        $users = new UserModel();
        $user = $users->find($this->userId());

        if (! $user) {
            session()->destroy();

            return redirect()->to(site_url('login'));
        }

        $db = db_connect();
        $payMethods = [];
        $linkedIds = [];

        // Kartu dikelola lewat "Saved Payment Cards", jadi bagian ini hanya untuk metode non-kartu
        if ($db->tableExists('linked_payments')) {
            $payMethods = $db->table('payment_methods')->where('status', 1)->where('code !=', 'credit_card')
                ->orderBy('id', 'ASC')->get()->getResultArray();
            $linkedIds = array_map('intval', array_column(
                $db->table('linked_payments')->select('payment_method_id')->where('user_id', $this->userId())->get()->getResultArray(),
                'payment_method_id'
            ));
        }

        return view('profile/index', [
            'title'      => 'My Profile - MuazaGo',
            'user'       => $user,
            'cards'      => (new PaymentCardModel())->forUser($this->userId()),
            'addresses'  => (new AddressModel())->forUser($this->userId()),
            'maxCards'   => PaymentCardModel::MAX_CARDS,
            'payMethods' => $payMethods,
            'linkedIds'  => $linkedIds,
        ]);
    }

    /** Simpan Personal Information (nama lengkap + username publik). */
    public function update()
    {
        $userId = $this->userId();

        // Kiriman berupa array atau bukan UTF-8 dianggap kosong
        $input = [];
        foreach (['full_name', 'username'] as $field) {
            $value = $this->request->getPost($field);
            $input[$field] = is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
        }

        $rules = [
            'full_name' => ['label' => 'Full name', 'rules' => 'required|min_length[2]|max_length[120]'],
            'username'  => [
                'label' => 'Username',
                'rules' => "required|min_length[3]|max_length[30]|regex_match[/^[a-z0-9]+(-[a-z0-9]+)*$/]|is_unique[users.username,id,{$userId}]",
                'errors' => [
                    'regex_match' => 'Use lowercase letters, digits, and single hyphens only.',
                    'is_unique'   => 'This username is already taken.',
                ],
            ],
        ];

        if (! $this->validateData($input, $rules)) {
            // Sama dengan withInput(), tetapi memakai isian yang sudah dibersihkan
            return redirect()->to(site_url($this->page))
                ->with('_ci_old_input', ['get' => [], 'post' => $input])
                ->with('profile_errors', $this->validator->getErrors());
        }

        (new UserModel())->update($userId, $input);

        session()->set($input);

        return redirect()->to(site_url($this->page))->with('success', 'Profile updated.');
    }

    /**
     * Simpan kartu DEMO (simulasi pembayaran).
     * Server TIDAK menerima nomor kartu lengkap maupun CVV: hanya merek, 4 digit terakhir,
     * masa berlaku, dan nama pemilik. Kartu ini hanya dipakai untuk simulasi di halaman pembayaran.
     */
    public function storeCard()
    {
        $userId = $this->userId();
        $post = $this->request->getPost();

        $holder = trim((string) ($post['holder_name'] ?? ''));
        $brand  = (string) ($post['brand'] ?? '');
        $last4  = preg_replace('/\D+/', '', (string) ($post['last4'] ?? ''));
        $expiry = trim((string) ($post['expiry'] ?? ''));

        $fail = fn (array $errors) => redirect()->to(site_url('profile') . '#cards')
            ->with('card_errors', $errors)
            ->with('card_old', [
                'holder_name' => $holder,
                'brand'       => $brand,
                'last4'       => $last4,
                'expiry'      => $expiry,
                'is_default'  => (bool) ($post['is_default'] ?? false),
            ])
            ->with('open_card_modal', true);

        $errors = [];

        if ($holder === '' || mb_strlen($holder) > 120) {
            $errors['holder_name'] = 'Enter the cardholder name.';
        }

        if (! in_array($brand, PaymentCardModel::BRANDS, true)) {
            $errors['brand'] = 'Choose a card brand.';
        }

        if (! preg_match('/^\d{4}$/', $last4)) {
            $errors['last4'] = 'Enter exactly 4 digits.';
        }

        $month = 0;
        $year = 0;
        if (preg_match('#^(0[1-9]|1[0-2])\s*/\s*(\d{2}|\d{4})$#', $expiry, $m)) {
            $month = (int) $m[1];
            $year = strlen($m[2]) === 2 ? 2000 + (int) $m[2] : (int) $m[2];
        }
        if ($month === 0 || $year < (int) date('Y') || ($year === (int) date('Y') && $month < (int) date('n'))) {
            $errors['expiry'] = 'Enter a valid, unexpired date (MM/YY).';
        }

        $model = new PaymentCardModel();

        if ($errors === [] && $model->where('user_id', $userId)->countAllResults() >= PaymentCardModel::MAX_CARDS) {
            $errors['last4'] = 'You can save up to ' . PaymentCardModel::MAX_CARDS . ' cards.';
        }

        if ($errors === [] && $model->where(['user_id' => $userId, 'brand' => $brand, 'last4' => $last4, 'exp_month' => $month, 'exp_year' => $year])->first()) {
            $errors['last4'] = 'This demo card is already saved.';
        }

        if ($errors !== []) {
            return $fail($errors);
        }

        $isFirst = $model->where('user_id', $userId)->countAllResults() === 0;
        $makeDefault = $isFirst || (bool) ($post['is_default'] ?? false);

        if ($makeDefault) {
            $model->where('user_id', $userId)->set('is_default', 0)->update();
        }

        $model->insert([
            'user_id'     => $userId,
            'holder_name' => $holder,
            'brand'       => $brand,
            'last4'       => $last4,
            'exp_month'   => $month,
            'exp_year'    => $year,
            'is_default'  => $makeDefault ? 1 : 0,
        ]);

        return redirect()->to(site_url('profile') . '#cards')->with('success', 'Demo card saved.');
    }

    /** Hubungkan atau lepas metode pembayaran (simulasi: hanya menyimpan pilihan). */
    public function togglePayment(int $methodId)
    {
        $db = db_connect();
        $back = redirect()->to(site_url('profile') . '#payments');

        $method = $db->table('payment_methods')->where('id', $methodId)->where('status', 1)->where('code !=', 'credit_card')->get()->getRowArray();

        if (! $method || ! $db->tableExists('linked_payments')) {
            return $back;
        }

        $where = ['user_id' => $this->userId(), 'payment_method_id' => $methodId];

        if ($db->table('linked_payments')->where($where)->countAllResults() > 0) {
            $db->table('linked_payments')->where($where)->delete();

            return $back->with('success', $method['name'] . ' disconnected.');
        }

        $db->table('linked_payments')->insert($where + ['created_at' => date('Y-m-d H:i:s')]);

        return $back->with('success', $method['name'] . ' connected (simulation).');
    }

    public function setDefaultCard(int $id)
    {
        $model = new PaymentCardModel();

        if ($model->where('user_id', $this->userId())->find($id)) {
            $model->where('user_id', $this->userId())->set('is_default', 0)->update();
            $model->update($id, ['is_default' => 1]);
        }

        return redirect()->to(site_url('profile') . '#cards')->with('success', 'Default card updated.');
    }

    public function deleteCard(int $id)
    {
        $model = new PaymentCardModel();
        $card = $model->where('user_id', $this->userId())->find($id);

        if ($card) {
            $model->delete($id);

            if ((int) $card['is_default'] === 1) {
                $next = $model->where('user_id', $this->userId())->orderBy('id', 'DESC')->first();
                if ($next) {
                    $model->update($next['id'], ['is_default' => 1]);
                }
            }
        }

        return redirect()->to(site_url('profile') . '#cards')->with('success', 'Card removed.');
    }
}