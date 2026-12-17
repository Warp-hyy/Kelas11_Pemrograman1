<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $records = db_connect()
            ->table('kapal')
            ->orderBy('nomor_kip', 'ASC')
            ->get()
            ->getResultArray();

        return view('dashboard', [
            'records'   => $records,
            'totalHours' => array_sum(array_map(
                static fn (array $record): int => (int) $record['jam_stop'],
                $records,
            )),
            'title'     => 'Dashboard | TAMIH',
        ]);
    }
}
