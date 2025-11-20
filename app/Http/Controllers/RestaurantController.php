<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function home() {
        return view('restaurant.home');
    }

    public function menu() {

        $menu = [
            ['nama' => 'Steak Daging Sapi Premium', 'harga' => 120000],
            ['nama' => 'Salmon Panggang Lemon Butter', 'harga' => 98000],
            ['nama' => 'Ayam Bakar Rempah Nusantara', 'harga' => 45000],
            ['nama' => 'Pasta Carbonara', 'harga' => 55000],
            ['nama' => 'Sup Krim Jamur', 'harga' => 30000],
            ['nama' => 'Nasi Goreng Special Chef', 'harga' => 40000],
            ['nama' => 'Iced Coffee Signature', 'harga' => 25000],
            ['nama' => 'Tiramisu Dessert Cake', 'harga' => 35000],
        ];

        return view('restaurant.menu', compact('menu'));
    }

    public function about() {
        return view('restaurant.about');
    }

    public function contact() {
        return view('restaurant.contact');
    }

    public function showReservationForm() {
        return view('restaurant.reservation');
    }

    public function reservation(Request $request) {
        $data = $request->validate([
            'nama' => 'required',
            'telepon' => 'required',
            'tanggal' => 'required',
            'waktu' => 'required',
            'jumlah_orang' => 'required',
        ]);

        return view('restaurant.reservation', compact('data'));
    }
}
