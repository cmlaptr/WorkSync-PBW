<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class NotifikasiController extends BaseController
{
    public function baca(int $idNotif)
    {
        $notifModel = new NotifikasiModel();
        $notif      = $notifModel->find($idNotif);

        if ($notif && (int) $notif['id_user'] === (int) session()->get('id_user')) {
            $notifModel->update($idNotif, ['is_read' => 1]);
            if (! empty($notif['id_tugas'])) {
                return redirect()->to('/tugas/detail/' . $notif['id_tugas']);
            }
        }

        return redirect()->back();
    }

    public function bacaSemua()
    {
        $idUser = (int) session()->get('id_user');
        (new NotifikasiModel())->where('id_user', $idUser)->set(['is_read' => 1])->update();
        return redirect()->back();
    }
}