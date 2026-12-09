<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\PaymentCardModel;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    private function userId(): int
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

        return view('profile/index', [
            'title'     => 'My Profile - MuazaGo',
            'user'      => $user,
            'cards'     => (new PaymentCardModel())->forUser($this->userId()),
            'addresses' => (new AddressModel())->forUser($this->userId()),
            'maxCards'  => PaymentCardModel::MAX_CARDS,
        ]);
    }

    /** Simpan Personal Information (nama lengkap + username publik). */
    public function update()
    {
        $userId = $this->userId();

        $rules = [
            'full_name' => 'required|min_length[2]|max_length[120]',
            'username'  => [
                'label' => 'Username',
                'rules' => "required|min_length[3]|max_length[30]|regex_match[/^[a-z0-9]+(-[a-z0-9]+)*$/]|is_unique[users.username,id,{$userId}]",
                'errors' => [
                    'regex_match' => 'Use lowercase letters, digits, and single hyphens only.',
                    'is_unique'   => 'This username is already taken.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('profile'))
                ->withInput()
                ->with('profile_errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));

        (new UserModel())->update($userId, [
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'username'  => $username,
        ]);

        session()->set('username', $username);

        return redirect()->to(site_url('profile'))->with('success', 'Profile updated.');
    }

    /**
     * Simpan kartu. Yang disimpan HANYA merek, 4 digit terakhir, masa berlaku, dan nama pemilik.
     * Nomor kartu lengkap dan CVV divalidasi lalu dibuang, tidak pernah ditulis ke database/log.
     */
    public function storeCard()
    {
        $userId = $this->userId();
        // Sengaja TIDAK memakai withInput(): nomor kartu dan CVV tidak boleh ikut tersimpan di flash session.
        $fail = fn (array $errors) => redirect()->to(site_url('profile') . '#cards')
            ->with('card_errors', $errors)
            ->with('card_old', [
                'holder_name' => trim((string) $this->request->getPost('holder_name')),
                'expiry'      => trim((string) $this->request->getPost('expiry')),
                'is_default'  => (bool) $this->request->getPost('is_default'),
            ])
            ->with('open_card_modal', true);

        $holder = trim((string) $this->request->getPost('holder_name'));
        $number = preg_replace('/\D+/', '', (string) $this->request->getPost('card_number'));
        $expiry = trim((string) $this->request->getPost('expiry'));
        $cvv    = trim((string) $this->request->getPost('cvv'));

        $errors = [];

        if ($holder === '' || mb_strlen($holder) > 120) {
            $errors['holder_name'] = 'Enter the name as printed on the card.';
        }

        $brand = PaymentCardModel::brand($number);
        if (strlen($number) < 13 || strlen($number) > 19 || ! PaymentCardModel::luhn($number)) {
            $errors['card_number'] = 'Enter a valid card number.';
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

        $cvvLength = $brand === 'Amex' ? 4 : 3;
        if (! preg_match('/^\d{' . $cvvLength . '}$/', $cvv)) {
            $errors['cvv'] = "Enter the {$cvvLength}-digit security code.";
        }

        $model = new PaymentCardModel();

        if ($errors === [] && $model->where('user_id', $userId)->countAllResults() >= PaymentCardModel::MAX_CARDS) {
            $errors['card_number'] = 'You can save up to ' . PaymentCardModel::MAX_CARDS . ' cards.';
        }

        $last4 = substr($number, -4);

        if ($errors === [] && $model->where(['user_id' => $userId, 'brand' => $brand, 'last4' => $last4, 'exp_month' => $month, 'exp_year' => $year])->first()) {
            $errors['card_number'] = 'This card is already saved.';
        }

        if ($errors !== []) {
            return $fail($errors);
        }

        $isFirst = $model->where('user_id', $userId)->countAllResults() === 0;
        $makeDefault = $isFirst || (bool) $this->request->getPost('is_default');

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

        return redirect()->to(site_url('profile') . '#cards')->with('success', 'Card saved.');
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
