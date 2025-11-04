# TODO: Modifikasi Upload File Material

## Tugas Utama
- [x] Update MaterialController untuk mendukung upload PDF, DOC, DOCX, PPT, PPTX dengan batas 10 MB
- [x] Update view materials/index.blade.php untuk menerima jenis file baru

## Langkah-langkah
1. [x] Edit app/Http/Controllers/MaterialController.php: Ubah validasi dan nama field
2. [x] Edit resources/views/materials/index.blade.php: Ubah label dan accept attribute
3. [ ] Test upload file baru
4. [x] Pastikan storage disk 'public' dikonfigurasi dengan benar (sudah linked)
