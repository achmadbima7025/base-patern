# Dokumentasi Komponen Form

Panduan lengkap penggunaan komponen form yang reusable dengan dukungan validasi dan styling konsisten.

## Daftar Komponen

### 1. Input Component

Field input teks dengan label, penanganan error, dan hints.

**Cara Pakai:**

```blade
<x-form.input
    name="email"
    type="email"
    label="Alamat Email"
    :error="$errors->first('email')"
    placeholder="john@example.com"
    hint="Kami tidak akan membagikan email Anda"
    required
/>
```

**Parameter:**

- `name` (wajib) - Nama field input
- `type` (opsional, default: 'text') - Tipe input (text, email, password, number, dll)
- `label` (opsional) - Teks label
- `value` (opsional) - Nilai default
- `error` (opsional) - Pesan error yang ditampilkan
- `placeholder` (opsional) - Teks placeholder
- `hint` (opsional) - Teks bantuan di bawah input
- `required` (opsional, default: false) - Tandai sebagai wajib diisi
- `disabled` (opsional, default: false) - Nonaktifkan input
- `readonly` (opsional, default: false) - Buat input hanya baca

**Fitur:**

- Penanganan nilai old() otomatis
- Styling error state
- Indikator field wajib (\*)
- Dukungan teks bantuan

---

### 2. Textarea Component

Input teks multi-baris dengan label dan penanganan error.

**Cara Pakai:**

```blade
<x-form.textarea
    name="deskripsi"
    label="Deskripsi"
    :error="$errors->first('deskripsi')"
    placeholder="Masukkan deskripsi..."
    rows="5"
    hint="Maksimal 500 karakter"
    required
/>
```

**Parameter:**

- `name` (wajib) - Nama field textarea
- `label` (opsional) - Teks label
- `value` (opsional) - Nilai default
- `error` (opsional) - Pesan error
- `placeholder` (opsional) - Teks placeholder
- `hint` (opsional) - Teks bantuan
- `rows` (opsional, default: 4) - Jumlah baris
- `required` (opsional, default: false) - Tandai wajib diisi
- `disabled` (opsional, default: false) - Nonaktifkan textarea
- `readonly` (opsional, default: false) - Buat hanya baca

---

### 3. Select Component

Dropdown select dengan options dan penanganan error.

**Cara Pakai:**

```blade
<x-form.select
    name="role"
    label="Role User"
    :options="['admin' => 'Administrator', 'user' => 'User Biasa']"
    :selected="$user->role"
    :error="$errors->first('role')"
    placeholder="Pilih role"
    required
/>
```

**Parameter:**

- `name` (wajib) - Nama field select
- `label` (opsional) - Teks label
- `options` (wajib) - Array pasangan nilai => label
- `selected` (opsional) - Nilai yang dipilih saat ini
- `error` (opsional) - Pesan error
- `placeholder` (opsional) - Teks opsi placeholder
- `hint` (opsional) - Teks bantuan
- `required` (opsional, default: false) - Tandai wajib diisi
- `disabled` (opsional, default: false) - Nonaktifkan select

**Fitur:**

- Penanganan nilai old() otomatis
- Dukungan opsi placeholder
- Styling error state

---

### 4. Checkbox Component

Checkbox tunggal dengan label dan penanganan error.

**Cara Pakai:**

```blade
<x-form.checkbox
    name="remember"
    label="Ingat saya"
    :checked="old('remember')"
    hint="Tetap login selama 30 hari"
/>

<x-form.checkbox
    name="terms"
    label="Saya setuju dengan Syarat dan Ketentuan"
    :error="$errors->first('terms')"
    required
/>
```

**Parameter:**

- `name` (wajib) - Nama field checkbox
- `label` (opsional) - Teks label
- `value` (opsional, default: '1') - Nilai checkbox
- `checked` (opsional, default: false) - Status checked awal
- `error` (opsional) - Pesan error
- `hint` (opsional) - Teks bantuan
- `disabled` (opsional, default: false) - Nonaktifkan checkbox

**Fitur:**

- Penanganan nilai old() otomatis
- Styling error state
- Teks bantuan di bawah label

---

### 5. Radio Component

Grup radio button dengan beberapa opsi.

**Cara Pakai:**

```blade
<x-form.radio
    name="jenis_kelamin"
    label="Jenis Kelamin"
    :options="['L' => 'Laki-laki', 'P' => 'Perempuan', 'O' => 'Lainnya']"
    :selected="$user->jenis_kelamin"
    :error="$errors->first('jenis_kelamin')"
    inline
/>
```

**Parameter:**

- `name` (wajib) - Nama field radio
- `label` (opsional) - Teks label grup
- `options` (wajib) - Array pasangan nilai => label
- `selected` (opsional) - Nilai yang dipilih saat ini
- `error` (opsional) - Pesan error
- `hint` (opsional) - Teks bantuan
- `inline` (opsional, default: false) - Tampilkan opsi secara horizontal
- `disabled` (opsional, default: false) - Nonaktifkan semua radio

**Fitur:**

- Penanganan nilai old() otomatis
- Layout inline atau stacked
- Styling error state

---

### 6. Button Component

Tombol dengan berbagai varian dan state loading.

**Cara Pakai:**

```blade
<x-form.button type="submit" variant="primary">
    Simpan Perubahan
</x-form.button>

<x-form.button variant="danger" :loading="$isProcessing">
    Hapus Akun
</x-form.button>

<x-form.button variant="outline" size="sm">
    Batal
</x-form.button>
```

**Parameter:**

- `type` (opsional, default: 'button') - Tipe tombol (button, submit, reset)
- `variant` (opsional, default: 'primary') - Varian style tombol
- `size` (opsional, default: 'md') - Ukuran tombol
- `disabled` (opsional, default: false) - Nonaktifkan tombol
- `loading` (opsional, default: false) - Tampilkan spinner loading

**Varian:**

- `primary` - Background biru (default)
- `secondary` - Background abu-abu
- `danger` - Background merah
- `success` - Background hijau
- `warning` - Background kuning
- `info` - Background cyan
- `outline` - Background putih dengan border
- `ghost` - Background transparan

**Ukuran:**

- `xs` - Ekstra kecil
- `sm` - Kecil
- `md` - Sedang (default)
- `lg` - Besar
- `xl` - Ekstra besar

**Fitur:**

- State loading dengan spinner
- Styling state disabled
- Berbagai varian warna
- Ukuran yang fleksibel

---

## Fitur Umum

Semua komponen form memiliki:

1. **Dukungan Validasi**
    - Tampilan pesan error
    - Styling error state (border merah)
    - Penanganan nilai old() otomatis

2. **Aksesibilitas**
    - Asosiasi label yang tepat
    - Indikator field wajib
    - Dukungan state disabled

3. **Styling Konsisten**
    - Class Tailwind CSS
    - State focus
    - Efek hover
    - Animasi transisi

4. **Fleksibilitas**
    - Atribut tambahan via `$attributes`
    - Class custom bisa digabung
    - Dukungan slot jika ada

## Contoh Penggunaan

### Contoh Form Lengkap

```blade
<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="space-y-6">
        <x-form.input
            name="name"
            label="Nama Lengkap"
            :error="$errors->first('name')"
            required
        />

        <x-form.input
            type="email"
            name="email"
            label="Alamat Email"
            :error="$errors->first('email')"
            required
        />

        <x-form.select
            name="role"
            label="Role"
            :options="['user' => 'User', 'admin' => 'Admin']"
            :error="$errors->first('role')"
            required
        />

        <x-form.textarea
            name="bio"
            label="Biografi"
            :error="$errors->first('bio')"
            rows="5"
        />

        <x-form.checkbox
            name="newsletter"
            label="Berlangganan newsletter"
        />

        <div class="flex justify-end space-x-4">
            <x-form.button type="button" variant="secondary">
                Batal
            </x-form.button>
            <x-form.button type="submit" variant="primary">
                Buat User
            </x-form.button>
        </div>
    </div>
</form>
```

### Contoh Form Pencarian

```blade
<form method="GET" action="{{ route('users.index') }}">
    <div class="flex gap-4">
        <div class="flex-1">
            <x-form.input
                name="search"
                placeholder="Cari..."
                :value="request('search')"
            />
        </div>
        <x-form.button type="submit" variant="primary">
            Cari
        </x-form.button>
    </div>
</form>
```

## Tips untuk Pemula

### 1. Cara Memanggil Komponen

Gunakan syntax `<x-nama-komponen>`:

```blade
<x-form.input name="email" />
```

### 2. Passing Variabel PHP

Gunakan `:` untuk variabel PHP:

```blade
<x-form.input :value="$user->email" />
```

Tanpa `:` untuk string biasa:

```blade
<x-form.input value="john@example.com" />
```

### 3. Menampilkan Error Validasi

Selalu pass error dari `$errors`:

```blade
<x-form.input
    name="email"
    :error="$errors->first('email')"
/>
```

### 4. Field Wajib Diisi

Tambahkan atribut `required`:

```blade
<x-form.input name="email" required />
```

### 5. Menambahkan Class Custom

Merge class tambahan:

```blade
<x-form.button class="w-full">
    Tombol Full Width
</x-form.button>
```

### 6. Menggunakan Old Values

Komponen otomatis handle `old()`:

```blade
<!-- Nilai otomatis diisi dari old() jika ada error validasi -->
<x-form.input name="email" />
```

### 7. Placeholder vs Hint

- **Placeholder**: Teks di dalam input (hilang saat diisi)
- **Hint**: Teks bantuan di bawah input (selalu terlihat)

```blade
<x-form.input
    name="email"
    placeholder="Masukkan email"
    hint="Gunakan email aktif Anda"
/>
```

## Troubleshooting

### Komponen tidak muncul

**Solusi:**

```bash
php artisan view:clear
```

### Styling tidak sesuai

**Solusi:**

```bash
npm run build
```

### Error "Component not found"

**Pastikan:**

- File komponen ada di `resources/views/components/form/`
- Nama file sesuai dengan nama komponen
- Gunakan syntax yang benar: `<x-form.input>`

## Bantuan Lebih Lanjut

- Lihat halaman demo: `/components-demo`
- Baca dokumentasi utama: `COMPONENTS.md`
- Lihat contoh di file view yang sudah ada
