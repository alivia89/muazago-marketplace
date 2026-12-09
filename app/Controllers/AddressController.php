<?php

namespace App\Controllers;

use App\Models\AddressModel;

class AddressController extends BaseController
{
    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    public function index()
    {
        if ($this->userId() <= 0) {
            return redirect()->to(site_url('/'))->with('error', 'Please log in first.');
        }

        $model = new AddressModel();
        $return = $this->request->getGet('return') === 'checkout' ? 'checkout' : '';

        return view('address/index', [
            'title' => 'Delivery Addresses - MuazaGo',
            'addresses' => $model->forUser($this->userId()),
            'countries' => AddressModel::COUNTRIES,
            'return' => $return,
        ]);
    }

    public function store()
    {
        $userId = $this->userId();
        if ($userId <= 0) {
            return redirect()->to(site_url('/'));
        }

        $codes = implode(',', array_keys(AddressModel::COUNTRIES));
        $phoneCodes = implode(',', array_column(AddressModel::COUNTRIES, 1));

        $rules = [
            'label'      => 'permit_empty|max_length[50]',
            'recipient'  => 'required|max_length[120]',
            'phone_code' => "required|in_list[{$phoneCodes}]",
            'phone'      => 'required|regex_match[/^[0-9\s\-]{6,15}$/]',
            'country'    => "required|in_list[{$codes}]",
            'street'     => 'required|max_length[255]',
            'unit'       => 'permit_empty|max_length[120]',
            'city'       => 'required|max_length[100]',
            'region'     => 'permit_empty|max_length[100]',
            'postal'     => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new AddressModel();
        $isFirst = $model->where('user_id', $userId)->countAllResults() === 0;
        $makeDefault = $isFirst || (bool) $this->request->getPost('is_default');

        if ($makeDefault) {
            $model->where('user_id', $userId)->set('is_default', 0)->update();
        }

        $post = $this->request->getPost();

        $model->insert([
            'user_id'    => $userId,
            'label'      => trim((string) ($post['label'] ?? '')) ?: null,
            'recipient'  => trim($post['recipient']),
            'phone'      => $post['phone_code'] . ' ' . preg_replace('/\s+/', '', $post['phone']),
            'country'    => AddressModel::COUNTRIES[$post['country']][0],
            'street'     => trim($post['street']),
            'unit'       => trim((string) ($post['unit'] ?? '')) ?: null,
            'city'       => trim($post['city']),
            'region'     => trim((string) ($post['region'] ?? '')) ?: null,
            'postal'     => trim((string) ($post['postal'] ?? '')) ?: null,
            'is_default' => $makeDefault ? 1 : 0,
        ]);

        if ($this->request->getPost('return') === 'checkout') {
            return redirect()->to(site_url('checkout'));
        }

        return redirect()->to(site_url('addresses'))->with('success', 'Address saved.');
    }

    public function setDefault(int $id)
    {
        $model = new AddressModel();
        $address = $model->where('user_id', $this->userId())->find($id);

        if ($address) {
            $model->where('user_id', $this->userId())->set('is_default', 0)->update();
            $model->update($id, ['is_default' => 1]);
        }

        return redirect()->to(site_url('addresses'))->with('success', 'Default address updated.');
    }

    public function delete(int $id)
    {
        $model = new AddressModel();
        $address = $model->where('user_id', $this->userId())->find($id);

        if ($address) {
            $model->delete($id);

            // jika yang dihapus alamat utama, jadikan alamat terbaru sebagai utama
            if ((int) $address['is_default'] === 1) {
                $next = $model->where('user_id', $this->userId())->orderBy('id', 'DESC')->first();
                if ($next) {
                    $model->update($next['id'], ['is_default' => 1]);
                }
            }
        }

        return redirect()->to(site_url('addresses'))->with('success', 'Address removed.');
    }
}