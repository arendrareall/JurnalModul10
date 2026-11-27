# Jawaban Essay - TP Modul 10 Pemrograman Web

## Apa itu AJAX dan bagaimana cara kerjanya?

AJAX singkatan dari Asynchronous JavaScript and XML. Ini bukan bahasa pemrograman, tapi teknik yang dipakai di web supaya halaman bisa tukar data dengan server tanpa harus dimuat ulang seluruhnya. Jadi kalau ada perubahan, misalnya pengguna menekan sebuah tombol, yang diperbarui cuma bagian halaman yang perlu berubah. Dengan begitu halaman terasa lebih cepat dan lebih enak dipakai.

Secara umum AJAX memakai dua hal. Yang pertama objek `XMLHttpRequest` bawaan browser, fungsinya untuk meminta data ke web server. Yang kedua JavaScript dan HTML DOM, fungsinya untuk menampilkan data yang didapat ke halaman.

Alurnya kurang lebih begini. Pertama ada event di halaman web, misalnya tombol diklik atau halaman selesai dimuat. Setelah itu JavaScript membuat objek `XMLHttpRequest` dan mengirim request ke web server. Server memproses request tersebut dan mengirim response balik ke client. Response itu dibaca oleh JavaScript, lalu JavaScript mengubah isi halaman lewat DOM tanpa reload.

## Contoh kasus nyata AJAX untuk meningkatkan User Experience

Contoh yang paling mudah ditemui adalah kolom pencarian Google. Waktu kita mengetik, saran pencarian langsung muncul di bawah kolom tanpa halaman berpindah atau dimuat ulang. Setiap kali kita mengetik, browser mengirim request ke server di belakang layar, lalu hasilnya ditampilkan langsung.

Contoh lain adalah tombol like atau kolom komentar di media sosial. Begitu kita menekan like atau mengirim komentar, tampilannya langsung berubah dan posisi scroll kita tidak hilang. Tanpa AJAX, halaman harus dimuat ulang setiap kali kita berinteraksi, dan itu tentu mengganggu.
