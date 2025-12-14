<?php

if (!function_exists('translateStatus')) {
    /**
     * Translate status to Indonesian
     */
    function translateStatus($status)
    {
        $translations = [
            'Available' => 'Tersedia',
            'Borrowed' => 'Dipinjam',
            'Damaged' => 'Rusak',
            'Maintenance' => 'Perbaikan',
            'Lost' => 'Hilang',
        ];

        return $translations[$status] ?? $status;
    }
}

if (!function_exists('translateAction')) {
    /**
     * Translate action to Indonesian
     */
    function translateAction($action)
    {
        $translations = [
            'created' => 'Dibuat',
            'updated' => 'Diperbarui',
            'deleted' => 'Dihapus',
            'status_changed' => 'Status Diubah',
        ];

        return $translations[$action] ?? ucfirst($action);
    }
}
