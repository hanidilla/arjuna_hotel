<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\CategoryContentModel;
use App\Http\Controllers\Controller;
use App\Models\ContactModel;
use App\Models\ContentModel;
use App\Models\ImageModel;

use Illuminate\Http\Request;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\File;

class ContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id_category_content = null)
    {
        $categories = CategoryContentModel::all();
        $selectedCategory = null;
        if ($id_category_content) {
            $selectedCategory = CategoryContentModel::find($id_category_content);
        }
        $contents = [];
        if ($id_category_content) {
            $contents = ContentModel::where('id_category_content', $id_category_content)->get();
        }
        // dd($contents);
        return view('dashboard.content_manager.index', compact('categories', 'contents', 'id_category_content', 'selectedCategory'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create($id_category_content)
    {
        //dd($id_category_content);
        // Cek jika kategori ada
        $categories = CategoryContentModel::find($id_category_content);
        //dd($categories);
        return view('dashboard.content_manager.create', [
            'categories' => $categories,
            'id' => $id_category_content
        ]);
    }


    public function contact()
    {
        $contacts = ContactModel::all();
        return view('dashboard.content_manager.contactindex', compact('contacts'));
    }
    public function contactcreate()
    {
        return view('dashboard.content_manager.contact');
    }

    public function contactedit($id)
    {
        try {
            $contacts = ContactModel::find($id);
            return view('dashboard.content_manager.contactedit', ['contacts' => $contacts]);
        } catch (\Exception $e) {
            return redirect()->route('contact')->with('error', 'Contact not found.');
        }
    }

    public function storeCont(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'name_contact' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'phone' => 'required|string|max:255',
                'ig' => 'required|string|max:255',
                'email' => 'required|string|max:255',
                'fb' => 'required|string|max:255',
                'tiktok' => 'required|string|max:255',
                'gmaps' => 'required|string|max:255',
                'yt' => 'required|string|max:255',
            ]);

            // Simpan data kontak baru
            $contactpayloud = ContactModel::create([
                'name_contact' => $request->input('name_contact'),
                'address' => $request->input('address'),
                'phone' => $request->input('phone'),
                'ig' => $request->input('ig'),
                'email' => $request->input('email'),
                'facebook' => $request->input('fb'),
                'tiktok' => $request->input('tiktok'),
                'gmaps' => $request->input('gmaps'),
                'youtube' => $request->input('yt'),
            ]);
            //dd($contactpayloud);
            // Redirect dengan pesan sukses
            return redirect()->back()->with('success', 'Contact saved successfully.');
        } catch (\Exception $e) {
            // Redirect dengan pesan error
            return redirect()->back()->with('error', 'An error occurred while saving the contact.');
        }
    }

    public function updateCont(Request $request, $id)
    {
        try {
            $request->validate([
                'address' => 'required|string|max:255',
                'name_contact' => 'required|string|max:255',
                'phone' => 'required|string|max:255', 
                'ig' => 'required|string|max:255',
                'email' => 'required|string|max:255',
                'fb' => 'required|string|max:255',
                'tiktok' => 'required|string|max:255',
                'gmaps' => 'required|string|max:255',
                'yt' => 'required|string|max:255',
            ]);
            $contact = ContactModel::find($id);
            if ($contact) {
                $contact->update([
                    'address' => $request->input('address'),
                    'name_contact' => $request->input('name_contact'),
                    'phone' => $request->input('phone'),
                    'ig' => $request->input('ig'),
                    'email' => $request->input('email'),
                    'facebook' => $request->input('fb'),
                    'tiktok' => $request->input('tiktok'),
                    'gmaps' => $request->input('gmaps'),
                    'youtube' => $request->input('yt'),
                ]);
            }
            return redirect()->route('contact')->with('success', 'Contact updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the contact.');
        }
    }
    public function contactdelete($id)
    {
        try {
            // Ambil data kontak berdasarkan id
            $contact = ContactModel::find($id);
            
            // Hapus data kontak jika ditemukan
            if ($contact) {
                $contact->delete();
                return redirect()->back()->with('success', 'Kontak berhasil dihapus.');
            }

            return redirect()->back()->with('error', 'Kontak tidak ditemukan.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus kontak.');
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //phpinfo();
        //dd($request->all(), $request->file('image'));
        try {
            // Validasi input form
            $request->validate([
                'title_content' => 'required|string|max:255',
                'content' => 'nullable|string|max:255',
                'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'price' => 'nullable|string|min:0',
            ]);

            // Ambil data kategori
            $category = CategoryContentModel::find($request->input('id_category_content'));
            $name_category_content = Str::slug($category->name_category_content, '_');
            $title_content = $request->input('title_content');
            $content = $request->input('content');
            $slug = Str::slug($title_content, '-');
            $price = $request->input('price');
            if ($price) {
                // Hapus semua karakter khusus, whitespace, line break, dan karakter unicode
                $cleanPrice = preg_replace('/[^0-9]/', '', $price);
                // Format ulang dengan Rp di depan
                $price = !empty($cleanPrice) ? 'Rp' . $cleanPrice : null;
            }

            // Simpan data konten ke tabel content
            $create_payload = [
                'title_content' => $title_content,
                'content' => $content,
                'slug' => $slug,
                'price' => $price,
                'id_category_content' => $category->id_category_content,
                'created_by' => auth()->id() ?? null
            ];

            $contentData = ContentModel::create($create_payload);
            $content_id = $contentData->id_content;  // Ambil ID dari konten yang baru disimpan
            // dd($contentData);

            // Proses penyimpanan gambar jika ada
            if ($request->hasFile('image')) {
                $images = $request->file('image');
                $imageCount = 1;  // Mulai dari 1 untuk penamaan gambar

                foreach ($images as $image) {
                    if (!$image->isValid()) {
                        continue;
                    }

                    $extension = $image->getClientOriginalExtension();
                    $filename = "{$name_category_content}-{$content_id}-{$imageCount}.{$extension}";
                    $public_path = 'dashboard/' . strval(date('y-m')) . '/';
                    //dd($public_path);
                    $destination_path = 'app/public/' . $public_path;
                    //dd($destination_path);
                    if ($image->move(storage_path($destination_path), $filename)) {
                        //$contentData->update(['image' => 'storage/' . $public_path . $filename]);
                        //dd($image);
                        $image_payload = [
                            'id_content' => $content_id,
                            'image' => 'storage/' . $public_path . $filename,
                            'created_by' => auth()->id() ?? null,
                        ];
                        //dd($content_id, $image_payload);
                        try {
                            $imagePayload = ImageModel::create($image_payload);
                        } catch (\Exception $e) {
                            //dd($e);
                        }

                        //dd($image_payload);
                        //untuk update di kolom 'image' table content
                        DB::table('content')
                            ->where('id_content', $content_id)
                            ->update(['image' => 'storage/' . $public_path . $filename]);
                        $imageCount += 1;
                        continue;
                    }
                    redirect()->back()->with('error', 'An issue occurred while saving.');
                }
            }
            // Redirect setelah berhasil
            return redirect()->route('content', ['id_category_content' => $request->input('id_category_content')])
                ->with('success', 'Content and images have been saved.');
        } catch (\Exception $e) {
            // Log error jika terjadi masalah
            Log::error('Error saving content: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An issue occurred while saving.');
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_content)
    {
        $content = ContentModel::find($id_content);
        return view('dashboard.content_manager.edit', ['contents' => $content]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'title_content' => 'required|string|max:255',
                'content' => 'nullable|string|max:255',
                'price' => 'nullable|string|max:255',
                'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $contentUpdate = ContentModel::findOrFail($id);
            $kategori = CategoryContentModel::find($contentUpdate->id_category_content);
            $name_category_content = Str::slug($kategori->name_category_content, '_');
            $title_content = $request->input('title_content');
            $content = $request->input('content');
            $price = $request->input('price');
            if ($price) {
                // Hapus semua karakter khusus, whitespace, line break, dan karakter unicode
                $cleanPrice = preg_replace('/[^0-9]/', '', $price);
                // Format ulang dengan Rp di depan
                $price = !empty($cleanPrice) ? 'Rp' . $cleanPrice : null;
            }
            $slug = Str::slug($title_content, '-');

            $updatepayload = [
                'title_content' => $title_content,
                'content' => $content,
                'price' => $price,
                'slug' => $slug,
                'updated_at' => now(),
            ];
            $contentUpdate->update($updatepayload);

            if ($request->hasFile('image')) {
                if ($contentUpdate->image) {
                    $old_path = storage_path('app/public' . $contentUpdate->image);
                    if (file_exists($old_path)) {
                        unlink($old_path);
                    }
                    ImageModel::where('id_content', $id)->delete();
                }
                //proses gambar baru
                $images = $request->file('image');
                $imageCount = 1;
                foreach ($images as $image) {
                    if (!$image->isValid()) {
                        continue;
                    }
                    $extension = $image->getClientOriginalExtension();
                    $filename = "{$name_category_content}-{$id}-{$imageCount}.{$extension}";
                    $public_path = 'dashboard/' . strval(date('y-m')) . '/';
                    $destination_path = 'app/public/' . $public_path;
                    if ($image->move(storage_path($destination_path), $filename)) {
                        ImageModel::create([
                            'id_content' => $id,
                            'image' => 'storage/' . $public_path . $filename,
                            'created_by' => auth()->id() ?? null,
                        ]);
                        DB::table('content')
                            ->where('id_content', $id)
                            ->update(['image' => 'storage/' . $public_path . $filename]);

                        $imageCount += 1;
                        continue;
                    }
                    redirect()->back()->with('error', 'An issue occurred while saving.');
                }
            }
            // Redirect setelah berhasil
            return redirect()->route('content', ['id_category_content' => $request->input('id_category_content')])
                ->with('success', 'Content and images have been saved.');
        } catch (\Exception $e) {
            // Log error jika terjadi masalah
            Log::error('Error saving content: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An issue occurred while saving.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $contentData = ContentModel::findOrFail($id);
            $imagePath = storage_path('app/public/dashboard/' . $contentData->image);
            if (File::Exists($imagePath)) {
                File::delete($imagePath);
            }
            $contentData->delete();
            return redirect()->route('content', ['id_category_content' => $contentData->id_category_content])
                ->with('success', 'Content and images have been deleted.');
        } catch (\Exception $e) {
            Log::error('Error deleting content: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An issue occurred while deleting the content.');
        }
    }
}
