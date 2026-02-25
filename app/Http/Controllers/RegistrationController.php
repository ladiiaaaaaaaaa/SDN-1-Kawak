<?php

namespace App\Http\Controllers;

use App\Models\Student;

class RegistrationController extends Controller
{
    public function form()
    {
        return view('registration.form');
    }

    public function submit()
    {
        $validated = request()->validate([
            'student_name' => 'required|string|max:255',
            'student_birth_date' => 'required|date',
            'student_gender' => 'required|in:L,P',
            'student_address' => 'required|string',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'parent_email' => 'required|email',
        ]);

        // Simpan ke database
        Student::create([
            'name' => $validated['student_name'],
            'nis' => 'TMP-' . time(), // Temporary NIS
            'grade' => '1', // Default untuk siswa baru
            'gender' => $validated['student_gender'],
            'birth_date' => $validated['student_birth_date'],
            'address' => $validated['student_address'],
            'phone_parent' => $validated['parent_phone'],
            'parent_name' => $validated['parent_name'],
            'parent_email' => $validated['parent_email'],
            'enrollment_date' => now(),
            'is_active' => false, // Menunggu verifikasi
        ]);

        return redirect()->route('registration.success')
            ->with('success', 'Pendaftaran Anda telah diterima. Kami akan menghubungi Anda segera.');
    }

    public function success()
    {
        return view('registration.success');
    }
}
