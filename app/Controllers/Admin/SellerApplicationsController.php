<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminStoreModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Halaman Seller Applications. Setujui dan tolak tetap lewat SellerApprovalController (JSON). */
class SellerApplicationsController extends BaseController
{
    private const STATUSES = ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'];

    /** Daftar pengajuan, bisa dicari (?q=) dan difilter (?status=pending|approved|rejected). */
    public function index()
    {
        $q = AdminStoreModel::searchTerm($this->request->getGet('q'));
        $status = $this->request->getGet('status');
        $status = is_string($status) && isset(self::STATUSES[$status]) ? $status : '';

        // Yang menunggu keputusan selalu di atas
        $applications = (new AdminStoreModel())->stores($q)
            ->orderBy("s.approval_status = 'Pending'", 'DESC', false)
            ->orderBy('s.id', 'DESC')
            ->get()->getResultArray();

        // Angka di tab mengikuti kata pencarian
        $counts = ['' => count($applications), 'pending' => 0, 'approved' => 0, 'rejected' => 0];
        foreach ($applications as $application) {
            $counts[strtolower($application['approval_status'])]++;
        }

        if ($status !== '') {
            $applications = array_filter($applications, static fn (array $a): bool => strtolower($a['approval_status']) === $status);
        }

        return view('admin/applications/index', [
            'title'        => 'Seller Applications',
            'applications' => $applications,
            'counts'       => $counts,
            'tabs'         => ['' => 'All'] + self::STATUSES,
            'q'            => $q,
            'status'       => $status,
        ]);
    }

    /** Detail satu pengajuan dan riwayat keputusannya. */
    public function show(int $storeId)
    {
        $model = new AdminStoreModel();
        $application = $model->stores()->where('s.id', $storeId)->get()->getRowArray();

        if ($application === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/applications/show', [
            'title'       => 'Seller application',
            'application' => $application,
            'history'     => $model->history($storeId),
        ]);
    }
}
