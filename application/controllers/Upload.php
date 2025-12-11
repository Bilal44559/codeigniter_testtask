<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Upload extends CI_Controller
{
    private $upload_path;
    private $cipher = 'AES-256-CBC';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        $this->load->model('File_model');
        $outside = FCPATH . '../secure_uploads/';
        if (is_dir($outside) && is_writable($outside)) {
            $this->upload_path = realpath($outside) . DIRECTORY_SEPARATOR;
        } else {
            $this->upload_path = FCPATH . 'writable/uploads/';
        }
        if (!is_dir($this->upload_path)) mkdir($this->upload_path, 0750, true);

        // Ensure encryption key set
        if (empty($this->config->item('encryption_key'))) {
            show_error('Server configuration error: missing encryption key.', 500);
        }
        // extra headers to reduce clickjacking & caching
        header('X-Frame-Options: DENY');
        header('Cache-Control: no-store, no-cache, must-revalidate');
    }

    private function require_login()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('/');
        }
    }

    public function index()
    {
        $this->require_login();
        $user_id = $this->session->userdata('user_id');
        $data['file'] = $this->File_model->get_by_user($user_id);
        $this->load->view('upload/form', $data);
    }

    public function do_upload()
    {
        $this->require_login();
        $user_id = $this->session->userdata('user_id');

        if (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Upload failed');
            redirect('upload');
        }
        $file = $_FILES['image'];

        // size limit
        if ($file['size'] > 5 * 1024 * 1024) {
            $this->session->set_flashdata('error', 'File too large (max 5MB)');
            redirect('upload');
        }

        // MIME check
        if (!function_exists('finfo_open')) {
            $this->session->set_flashdata('error', 'Server misconfigured: fileinfo extension required');
            redirect('upload');
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mime, $allowed)) {
            $this->session->set_flashdata('error', 'Only images allowed');
            redirect('upload');
        }

        // magic bytes (strict)
        $fh = fopen($file['tmp_name'], 'rb');
        $bytes = fread($fh, 16);
        fclose($fh);
        if (!$this->check_magic($bytes, $mime)) {
            $this->session->set_flashdata('error', 'File signature mismatch');
            redirect('upload');
        }

        // Re-encode image to strip metadata / polyglot payloads
        $image_contents = file_get_contents($file['tmp_name']);
        $image = @imagecreatefromstring($image_contents);
        if ($image === false) {
            $this->session->set_flashdata('error', 'Invalid image file');
            redirect('upload');
        }
        ob_start();
        // Keep original type
        switch ($mime) {
            case 'image/png':
                imagepng($image);
                break;
            case 'image/gif':
                imagegif($image);
                break;
            case 'image/webp':
                if (function_exists('imagewebp')) imagewebp($image);
                else imagepng($image);
                break;
            default:
                imagejpeg($image, null, 90);
        }
        $clean_contents = ob_get_clean();
        imagedestroy($image);

        // Encrypt
        $key = hash('sha256', $this->config->item('encryption_key'), true);
        $ivlen = openssl_cipher_iv_length($this->cipher);
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext = openssl_encrypt($clean_contents, $this->cipher, $key, OPENSSL_RAW_DATA, $iv);
        if ($ciphertext === false) {
            $this->session->set_flashdata('error', 'Encryption failed');
            redirect('upload');
        }

        // Ensure single file per user: delete previous stored file and DB row if exists
        $existing = $this->File_model->get_by_user($user_id);
        if ($existing) {
            $existing_path = $this->upload_path . $existing->stored_name;
            if (is_file($existing_path)) @unlink($existing_path);
            $this->File_model->delete($existing->id);
        }

        // Save to disk with random name
        $stored_name = bin2hex(openssl_random_pseudo_bytes(16));
        $stored_path = $this->upload_path . $stored_name;
        if (file_put_contents($stored_path, $ciphertext) === false) {
            $this->session->set_flashdata('error', 'Unable to save file');
            redirect('upload');
        }
        // set file perms
        @chmod($stored_path, 0640);

        // Save DB record
        $this->File_model->create($user_id, $file['name'], $stored_name, $mime, bin2hex($iv));
        $this->session->set_flashdata('success', 'File uploaded successfully');
        redirect('upload');
    }

    public function view($id)
    {
        $this->require_login();
        $user_id = $this->session->userdata('user_id');
        $file = $this->File_model->get($id);
        if (!$file || intval($file->user_id) !== intval($user_id)) show_error('Not found', 404);
        $stored_path = $this->upload_path . $file->stored_name;
        if (!is_file($stored_path)) show_error('File missing', 404);
        $ciphertext = file_get_contents($stored_path);
        $key = hash('sha256', $this->config->item('encryption_key'), true);
        $iv = hex2bin($file->iv);
        $plaintext = openssl_decrypt($ciphertext, $this->cipher, $key, OPENSSL_RAW_DATA, $iv);
        if ($plaintext === false) show_error('Decryption failed', 500);
        // send headers
        header('Content-Type: ' . $file->mime);
        header('Content-Disposition: inline; filename="' . basename($file->original_name) . '"');
        echo $plaintext;
    }

    private function check_magic($bytes, $mime)
    {
        if ($mime === 'image/jpeg' && substr($bytes, 0, 3) === "\xFF\xD8\xFF") return true;
        if ($mime === 'image/png' && substr($bytes, 0, 8) === "\x89PNG\x0D\x0A\x1A\x0A") return true;
        if ($mime === 'image/gif' && (substr($bytes, 0, 6) === 'GIF87a' || substr($bytes, 0, 6) === 'GIF89a')) return true;
        if ($mime === 'image/webp' && substr($bytes, 0, 4) === 'RIFF' && substr($bytes, 8, 4) === 'WEBP') return true;
        return false;
    }
}
