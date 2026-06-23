<?php namespace App\Controllers;
use App\Models\{SettingModel, ServiceModel, GalleryModel};

class Admin extends BaseController {

    public function login() {
        // .php extension mat lagayein, CI4 khud add karega
        return view('admin/login');
    }
    public function auth() {
        $db = \Config\Database::connect();
        $user = $db->table('admin_users')
            ->where('username', $this->request->getPost('username'))
            ->get()
            ->getRow();

        if ($user && password_verify($this->request->getPost('password'), $user->password)) {
            session()->set([
                'admin_logged_in' => true,
                'admin_id' => $user->id,
                'admin_username' => $user->username,
                'admin_profile' => $user->profile_picture ?? 'default-avatar.png'
            ]);
            return redirect()->to('/admin/dashboard');
        }
        return redirect()->back()->with('error', 'Invalid credentials');
    }
    public function logout() { session()->remove('admin_logged_in'); return redirect()->to('/admin/login'); }

    public function dashboard() {
        $data['settings'] = (new SettingModel())->first();
        $data['services_count'] = (new ServiceModel())->countAllResults();
        $data['gallery_count'] = (new GalleryModel())->countAllResults();
        return view('admin/dashboard', $data);
    }

    public function settings() { $data['settings'] = (new SettingModel())->first(); return view('admin/settings', $data); }
    public function updateSettings() {
        (new SettingModel())->save([
            'id' => $this->request->getPost('id'),
            'shop_name' => $this->request->getPost('shop_name'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'email' => $this->request->getPost('email')
        ]);
        return redirect()->back()->with('success', 'Settings updated');
    }

    public function manageServices() { $data['services'] = (new ServiceModel())->findAll(); return view('admin/manage-services', $data); }
    public function addService() {
        (new ServiceModel())->insert($this->request->getPost());
        return redirect()->back()->with('success', 'Service added');
    }

    /**
     * Update existing service
     */
    public function updateService($id) {
        $serviceModel = new \App\Models\ServiceModel();

        $serviceModel->update($id, [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon')
        ]);

        return redirect()->back()->with('success', 'Service updated successfully! ✨');
    }

    /**
     * Delete service
     */
    public function deleteService($id) {
        $serviceModel = new \App\Models\ServiceModel();

        // Optional: Add confirmation check
        $serviceModel->delete($id);

        return redirect()->back()->with('success', 'Service deleted successfully! 🗑️');
    }

    public function manageGallery() {
        $data['images'] = (new \App\Models\GalleryModel())
            ->orderBy('created_at', 'DESC')
            ->findAll();
        return view('admin/manage-gallery', $data);
    }

    public function uploadImage() {
        $img = $this->request->getFile('image');

        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $uploadPath = 'uploads';
            $fullPath = ROOTPATH . 'public/' . $uploadPath . '/' . $newName;

            // ✅ Step 1: Pehle original file ko move karein
            $img->move($uploadPath, $newName);

            // ✅ Step 2: Ab image ko resize karein (Correct Syntax)
            try {
                $image = \Config\Services::image();

                // 👇 YAHAN FIX: withFile() use karein, file() nahi
                $image->withFile($fullPath)
                    ->resize(800, 800, true)  // width, height, maintain ratio
                    ->save($fullPath);
            } catch (\Exception $e) {
                // Agar resize fail ho bhi jaye, toh bhi original image save rahegi
                log_message('error', 'Image resize failed: ' . $e->getMessage());
            }

            // ✅ Step 3: Database mein entry karein
            (new \App\Models\GalleryModel())->insert([
                'image_path' => $newName,
                'caption' => $this->request->getPost('caption')
            ]);

            return redirect()->back()->with('success', 'Image uploaded & optimized! 🎉');
        }

        return redirect()->back()->with('error', 'Upload failed: ' . ($img ? $img->getErrorString() : 'No file'));
    }// ✅ Update image caption
    public function updateImage($id) {
        $galleryModel = new \App\Models\GalleryModel();

        $galleryModel->update($id, [
            'caption' => $this->request->getPost('caption')
        ]);

        return redirect()->back()->with('success', 'Image caption updated! ✨');
    }

// ✅ Delete image with file
    public function deleteImage($id) {
        $galleryModel = new \App\Models\GalleryModel();
        $image = $galleryModel->find($id);

        if ($image) {
            // Delete file from server
            $filePath = ROOTPATH . 'public/uploads/' . $image['image_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            // Delete from database
            $galleryModel->delete($id);
        }

        return redirect()->back()->with('success', 'Image deleted successfully! 🗑️');
    }
    // In Admin.php controller

    /**
     * Change Admin Password
     */
    public function changePassword() {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = \Config\Database::connect();
        $adminId = session()->get('admin_id');

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // Validate
        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'New passwords do not match!');
        }

        if (strlen($newPassword) < 8) {
            return redirect()->back()->with('error', 'Password must be at least 8 characters!');
        }

        // Verify current password
        $admin = $db->table('admin_users')->where('id', $adminId)->get()->getRow();

        if (!password_verify($currentPassword, $admin->password)) {
            return redirect()->back()->with('error', 'Current password is incorrect!');
        }

        // Update password
        $db->table('admin_users')->where('id', $adminId)->update([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        return redirect()->back()->with('success', 'Password changed successfully! 🔐');
    }

    /**
     * Update Admin Profile Picture
     */
    public function updateProfile() {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $adminId = session()->get('admin_id');
        $img = $this->request->getFile('profile_picture');

        if ($img && $img->isValid() && !$img->hasMoved()) {
            // Create uploads folder if not exists
            $uploadPath = 'uploads/admin';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Delete old profile picture
            $db = \Config\Database::connect();
            $admin = $db->table('admin_users')->where('id', $adminId)->get()->getRow();
            if ($admin && $admin->profile_picture && $admin->profile_picture !== 'default-avatar.png') {
                $oldPath = ROOTPATH . 'public/' . $uploadPath . '/' . $admin->profile_picture;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Upload new image
            $newName = $adminId . '_' . time() . '.' . $img->getExtension();
            $img->move($uploadPath, $newName);

            // Update database
            $db->table('admin_users')->where('id', $adminId)->update([
                'profile_picture' => $newName
            ]);

            // Update session
            session()->set('admin_profile', $newName);
        }

        return redirect()->back()->with('success', 'Profile picture updated! 🖼️');
    }

    /**
     * Admin Profile Page (Optional)
     */
    public function profile() {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = \Config\Database::connect();
        $data['admin'] = $db->table('admin_users')->where('id', session()->get('admin_id'))->get()->getRow();
        $data['settings'] = (new \App\Models\SettingModel())->first();

        return view('admin/profile', $data);
    }
}