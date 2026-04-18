# Panduan Komponen Form

## Pengenalan

Project ini menggunakan komponen Blade yang bisa dipakai ulang (reusable) dan konsisten untuk semua input form. Semua komponen mendukung validasi, penanganan error, dan styling yang modern.

## 🎨 Fitur Styling yang Ditingkatkan

### Peningkatan Visual

- ✨ **Desain Modern** - Sudut membulat, bayangan yang tepat, transisi halus
- 🎯 **Focus State Lebih Baik** - Indikator ring yang jelas dengan offset
- 🔴 **Error State yang Ditingkatkan** - Background merah dengan ikon error
- 💡 **Efek Hover** - Perubahan warna border saat hover
- ⚡ **Transisi Halus** - Durasi 200ms untuk semua perubahan state
- 🎨 **Tipografi Konsisten** - Label semibold, font weight yang tepat

### Peningkatan Aksesibilitas

- ♿ **Kontras Lebih Baik** - Warna teks yang lebih mudah dibaca
- 🎯 **Target Touch Lebih Besar** - Padding yang tepat untuk mobile
- 🔍 **Feedback Visual Jelas** - Ikon untuk error dan loading
- 📱 **Desain Responsive** - Bekerja sempurna di semua ukuran layar

## Halaman Demo

Lihat semua komponen dalam action:

```
http://base-pattern.test/components-demo
```

## Komponen yang Tersedia

### 1. Input (`x-form.input`)

Komponen input teks dengan berbagai tipe dan state yang jelas.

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

**Parameter yang Tersedia:**

- `name` (wajib) - Nama field
- `type` (opsional, default: 'text') - Tipe input (text, email, password, number, dll)
- `label` (opsional) - Label yang ditampilkan
- `value` (opsional) - Nilai default
- `error` (opsional) - Pesan error yang ditampilkan
- `placeholder` (opsional) - Teks placeholder
- `hint` (opsional) - Teks bantuan di bawah input
- `required` (opsional, default: false) - Tandai sebagai wajib diisi
- `disabled` (opsional, default: false) - Nonaktifkan input
- `readonly` (opsional, default: false) - Buat input hanya baca

**Fitur Styling:**

- Label semibold dengan indikator wajib (\*)
- Hover state dengan perubahan warna border
- Focus ring dengan offset
- Error state dengan background merah dan ikon
- Transisi halus untuk semua state

---

### 2. Textarea (`x-form.textarea`)

Input teks multi-baris dengan styling konsisten.

**Cara Pakai:**

```blade
<x-form.textarea
    name="deskripsi"
    label="Deskripsi"
    :error="$errors->first('deskripsi')"
    rows="5"
    hint="Maksimal 500 karakter"
    required
/>
```

**Parameter:**

- `name` (wajib) - Nama field
- `label` (opsional) - Label
- `value` (opsional) - Nilai default
- `error` (opsional) - Pesan error
- `placeholder` (opsional) - Teks placeholder
- `hint` (opsional) - Teks bantuan
- `rows` (opsional, default: 4) - Jumlah baris
- `required` (opsional) - Tandai wajib diisi
- `disabled` (opsional) - Nonaktifkan
- `readonly` (opsional) - Hanya baca

---

### 3. Select (`x-form.select`)

Dropdown select dengan dukungan placeholder.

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

- `name` (wajib) - Nama field
- `label` (opsional) - Label
- `options` (wajib) - Array pasangan nilai => label
- `selected` (opsional) - Nilai yang dipilih
- `error` (opsional) - Pesan error
- `placeholder` (opsional) - Teks placeholder
- `hint` (opsional) - Teks bantuan
- `required` (opsional) - Tandai wajib diisi
- `disabled` (opsional) - Nonaktifkan

**Fitur:**

- Opsi placeholder yang disabled
- Penanganan nilai old() otomatis
- Styling error state

---

### 4. Checkbox (`x-form.checkbox`)

Checkbox tunggal dengan label dan hint.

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

- `name` (wajib) - Nama field
- `label` (opsional) - Label
- `value` (opsional, default: '1') - Nilai checkbox
- `checked` (opsional, default: false) - Status awal
- `error` (opsional) - Pesan error
- `hint` (opsional) - Teks bantuan
- `disabled` (opsional) - Nonaktifkan

**Styling:**

- Alignment yang tepat dengan flex layout
- Shadow untuk depth
- Focus ring dengan offset

---

### 5. Radio (`x-form.radio`)

Grup radio button dengan layout inline/stacked.

**Cara Pakai:**

```blade
<x-form.radio
    name="jenis_kelamin"
    label="Jenis Kelamin"
    :options="['L' => 'Laki-laki', 'P' => 'Perempuan']"
    :selected="$user->jenis_kelamin"
    inline
/>
```

**Parameter:**

- `name` (wajib) - Nama field
- `label` (opsional) - Label grup
- `options` (wajib) - Array pasangan nilai => label
- `selected` (opsional) - Nilai yang dipilih
- `error` (opsional) - Pesan error
- `hint` (opsional) - Teks bantuan
- `inline` (opsional, default: false) - Tampilkan horizontal
- `disabled` (opsional) - Nonaktifkan semua radio

**Layout:**

- `inline` - Layout horizontal dengan gap
- Default - Layout vertikal (stacked)

---

### 6. Button (`x-form.button`)

Tombol dengan 8 varian dan state loading.

**Cara Pakai:**

```blade
<x-form.button type="submit" variant="primary">
    Simpan Perubahan
</x-form.button>

<x-form.button variant="danger" :loading="true">
    Hapus Akun
</x-form.button>

<x-form.button variant="outline" size="sm">
    Batal
</x-form.button>
```

**Parameter:**

- `type` (opsional, default: 'button') - Tipe tombol (button, submit, reset)
- `variant` (opsional, default: 'primary') - Varian warna
- `size` (opsional, default: 'md') - Ukuran tombol
- `disabled` (opsional) - Nonaktifkan tombol
- `loading` (opsional) - Tampilkan spinner loading

**Varian Warna:**

- `primary` - Biru (default)
- `secondary` - Abu-abu
- `danger` - Merah
- `success` - Hijau
- `warning` - Kuning
- `info` - Cyan
- `outline` - Putih dengan border
- `ghost` - Transparan

**Ukuran:**

- `xs` - Ekstra kecil
- `sm` - Kecil
- `md` - Sedang (default)
- `lg` - Besar
- `xl` - Ekstra besar

**State:**

- Normal - State default
- Loading - Animasi spinner
- Disabled - Opacity berkurang

---

## Penanganan Error

Semua komponen input menampilkan error dengan:

- 🔴 Border merah dan background merah muda
- ⚠️ Ikon error (SVG)
- 📝 Pesan error dengan font semibold
- 🎯 Spacing yang tepat (mt-1.5)

**Contoh:**

```blade
<x-form.input
    name="email"
    label="Email"
    :error="$errors->first('email')"
/>
```

Error akan ditampilkan sebagai:

```
⚠️ Field ini wajib diisi
```

---

## Detail Styling

### Warna

- **Primary**: Blue-600 (#2563eb)
- **Error**: Red-600 (#dc2626)
- **Success**: Green-600 (#16a34a)
- **Gray**: Gray-600 (#4b5563)

### Spacing

- Label margin: `mb-2`
- Hint/Error margin: `mt-1.5`
- Input padding: `px-4 py-2.5`
- Form spacing: `space-y-6`

### Border

- Default: `border-gray-300`
- Hover: `border-gray-400`
- Focus: `border-blue-500`
- Error: `border-red-300`

### Shadow

- Input: `shadow-sm`
- Button: `shadow-sm`
- Focus ring: `ring-2 ring-offset-1`

### Transisi

- Durasi: `200ms`
- Property: `all`
- Timing: `ease-in-out`

---

## Contoh Form Lengkap

```blade
<form method="POST" action="{{ route('users.store') }}" class="space-y-6">
    @csrf

    <div class="grid gap-6 md:grid-cols-2">
        <x-form.input
            name="name"
            label="Nama Lengkap"
            :error="$errors->first('name')"
            placeholder="John Doe"
            required
        />

        <x-form.input
            type="email"
            name="email"
            label="Email"
            :error="$errors->first('email')"
            placeholder="john@example.com"
            required
        />
    </div>

    <x-form.select
        name="role"
        label="Role"
        :options="['user' => 'User', 'admin' => 'Admin']"
        :error="$errors->first('role')"
        placeholder="Pilih role"
        required
    />

    <x-form.textarea
        name="bio"
        label="Biografi"
        :error="$errors->first('bio')"
        rows="5"
        hint="Ceritakan tentang diri Anda"
    />

    <x-form.checkbox
        name="newsletter"
        label="Berlangganan newsletter"
        hint="Terima update tentang fitur baru"
    />

    <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
        <x-form.button type="button" variant="outline">
            Batal
        </x-form.button>
        <x-form.button type="submit" variant="primary">
            Buat User
        </x-form.button>
    </div>
</form>
```

---

## Best Practices (Praktik Terbaik)

### 1. Layout Form

```blade
<form class="space-y-6">
    <!-- Gunakan space-y-6 untuk spacing vertikal yang konsisten -->
</form>
```

### 2. Grid Layout

```blade
<div class="grid gap-6 md:grid-cols-2">
    <!-- Dua kolom di layar medium ke atas -->
</div>
```

### 3. Grup Tombol

```blade
<div class="flex justify-end gap-3">
    <!-- Tombol rata kanan dengan gap -->
</div>
```

### 4. Pembatas Section

```blade
<div class="border-t border-gray-200 pt-6">
    <!-- Pemisah visual antar section -->
</div>
```

---

## Lokasi File

```
resources/views/components/
├── form/
│   ├── input.blade.php
│   ├── textarea.blade.php
│   ├── select.blade.php
│   ├── checkbox.blade.php
│   ├── radio.blade.php
│   ├── button.blade.php
│   └── README.md
└── card.blade.php
```

---

## Tips untuk Pemula

### 1. Cara Menggunakan Komponen

Komponen dipanggil dengan syntax `<x-nama-komponen>`:

```blade
<x-form.input name="email" label="Email" />
```

### 2. Passing Data ke Komponen

Gunakan `:` untuk passing variabel PHP:

```blade
<x-form.input :value="$user->email" />
```

Tanpa `:` untuk string biasa:

```blade
<x-form.input value="john@example.com" />
```

### 3. Menampilkan Error

Selalu pass error dari validation:

```blade
<x-form.input
    name="email"
    :error="$errors->first('email')"
/>
```

### 4. Required Field

Tambahkan `required` untuk field wajib:

```blade
<x-form.input name="email" required />
```

### 5. Styling Custom

Tambahkan class custom jika perlu:

```blade
<x-form.button class="w-full">
    Tombol Full Width
</x-form.button>
```

---

## Dokumentasi Lengkap

Lihat `resources/views/components/form/README.md` untuk dokumentasi detail setiap komponen.

Atau kunjungi `/components-demo` untuk melihat semua komponen dalam action.

## Butuh Bantuan?

Jika ada pertanyaan tentang komponen:

1. Lihat halaman demo di `/components-demo`
2. Baca dokumentasi lengkap di folder `components/form/`
3. Lihat contoh penggunaan di file view yang sudah ada
4. Buka issue di repository untuk pertanyaan spesifik
