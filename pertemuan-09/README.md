pada pertemuan 9 saya melakukan:

1. menyalin artepak bahan pertemuan 08, sebagai baseline pertemuan 09, dimana hasilnya masih sama seperti pertemuan 08.
2. membuat fungsi bersihkan($teks) untuk membatalkan eksekusi skrip html atau javascript sebelum output dihasilkan. tanpa fungsi bersihkan(), output akan dieksekusi.
3. membuat file dengan nama fungsi.php , berisi fungsi bersihkan() yang dipindahkan dari index.php pada index.pada index.php baris fungsi diganti dengan include("fungsi.php"); setelah pengujian, hasilnya tetap sama antara penulisan fungsi bersihkan() langsung di index.php maupun setelah fungsi bersihkan() dipindahkan ke fungsi.php.
4. membuat 1 session array assosiatif untuk menampung data dari form ($\_SESSION["data_form"]). dan outputnya dengan foreach.