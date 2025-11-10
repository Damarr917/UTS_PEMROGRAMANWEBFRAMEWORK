<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TemanController extends Controller
{
    private $dt = [
            [
                'idbuku'=>1,
                'namateman'=>'SRINZ',
                'alamat'=>'Jl. Air Air Qyu No 77',
                'kota'=>'Denpasar',
                'wa'=>'0817777777',
            ],
            [
                'idbuku'=>2,
                'namateman'=>'SAMSUDIN',
                'alamat'=>'Jl. Air Air Qyu No 77',
                'kota'=>'Denpasar',
                'wa'=>'0817777777',
            ],
        ];
    public function index(){
        $data = $this->dt;
        return view('teman', compact('data') );
    }
    public function detail( $id ){
        $data = collect($this->dt)->firstWhere("idbuku",$id);
        if(!$data){
            abort(404,"Data tidak ada");
        }
        return view('detailview',compact('data'));
    }
}