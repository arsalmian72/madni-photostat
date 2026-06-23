<?php namespace App\Controllers;
use App\Models\SettingModel;
use App\Models\ServiceModel;
use App\Models\GalleryModel;

class Home extends BaseController {

    public function index() {
        $data['settings'] = (new \App\Models\SettingModel())->first();

        $data['services'] = (new \App\Models\ServiceModel())
            ->orderBy('id', 'DESC')
            ->limit(6)
            ->findAll();

        $data['gallery'] = (new \App\Models\GalleryModel())
            ->orderBy('created_at', 'DESC')
            ->findAll(8);

        return view('pages/home', $data);
    }

    public function service() {
        $data['settings'] = (new \App\Models\SettingModel())->first();

        // ✅ Saari services (no limit)
        $data['services'] = (new \App\Models\ServiceModel())
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('pages/services', $data);
    }    public function services() {
        $data['settings'] = (new SettingModel())->first();
        $data['services'] = (new ServiceModel())->findAll();
        return view('pages/services', $data);
    }
    public function contact() {
        $data['settings'] = (new SettingModel())->first();
        return view('pages/contact', $data);
    }
    public function gallery() {
        $data['settings'] = (new \App\Models\SettingModel())->first();
        $data['gallery'] = (new \App\Models\GalleryModel())
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('pages/gallery', $data);
    }
}