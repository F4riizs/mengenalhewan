<?php
/* =====================================================================
   DATA HEWAN
   ---------------------------------------------------------------------
   Mau menambah / mengubah hewan? Cukup edit daftar di bawah ini.
   Kunci (mis. 'anjing') = "slug", dipakai juga untuk nama file:
     - suara : assets/audio/<slug>.mp3
     - foto  : assets/img/<slug>.jpg|png|webp   (opsional)

   Urutan isi tiap hewan (indeks):
     0 nama          1 habitat (Darat/Air/Udara)   2 jenis [..]
     3 emoji         4 teks habitat                5 makanan
     6 ciri-ciri     7 deskripsi singkat
   ===================================================================== */

$A = [
 'anjing'=>['Anjing','Darat',['Mamalia','Omnivora'],'🐶','Rumah, halaman, dan lingkungan sekitar manusia.','Daging, tulang, dan makanan khusus anjing','Menggonggong, menggoyangkan ekor, dan penciumannya sangat tajam','Sahabat setia manusia yang pandai menjaga rumah.'],
 'kucing'=>['Kucing','Darat',['Mamalia','Karnivora'],'🐱','Rumah dan lingkungan sekitar manusia.','Daging dan ikan','Kumis panjang, mengeong, dan tubuh yang lentur','Hewan peliharaan yang lincah dan suka bermain.'],
 'ayam'=>['Ayam','Darat',['Unggas','Omnivora'],'🐔','Kandang, halaman, dan peternakan.','Biji-bijian, cacing, dan serangga kecil','Memiliki jengger di kepala dan berkokok di pagi hari','Unggas yang bertelur dan sering mematuk makanan di tanah.'],
 'kuda'=>['Kuda','Darat',['Mamalia','Herbivora'],'🐴','Padang rumput dan peternakan.','Rumput dan jerami','Surai panjang di leher dan berlari sangat kencang','Hewan kuat yang bisa berlari cepat dan sering ditunggangi.'],
 'sapi'=>['Sapi','Darat',['Mamalia','Herbivora'],'🐮','Peternakan dan padang rumput.','Rumput dan jerami','Menghasilkan susu dan bersuara melenguh','Hewan ternak yang menghasilkan susu untuk kita minum.'],
 'elang'=>['Elang','Udara',['Unggas','Karnivora'],'🦅','Hutan, pegunungan, dan dekat perairan.','Tikus, ikan, dan burung kecil','Paruh tajam, mata tajam, dan sayap lebar','Pemburu di udara dengan penglihatan sangat tajam.'],
 'burung-hantu'=>['Burung Hantu','Udara',['Unggas','Karnivora'],'🦉','Hutan dan pepohonan, aktif di malam hari.','Tikus dan serangga','Mata besar dan kepala yang bisa berputar jauh','Pemburu malam dengan penglihatan dan pendengaran tajam.'],
 'merpati'=>['Merpati','Udara',['Unggas','Herbivora'],'🕊️','Kota, taman, dan kandang burung.','Biji-bijian dan jagung','Bulu putih atau abu-abu, lambang perdamaian, dan pandai pulang ke kandang','Burung jinak yang terkenal sebagai lambang perdamaian.'],
 'paus'=>['Paus','Air',['Mamalia','Karnivora'],'🐋','Samudra luas di seluruh dunia.','Krill, ikan kecil, dan cumi-cumi','Tubuh raksasa dan menyemprotkan air dari lubang di kepala','Hewan laut raksasa, ada yang terbesar yang pernah hidup di Bumi.'],
 'lumba-lumba'=>['Lumba-lumba','Air',['Mamalia','Karnivora'],'🐬','Laut dan perairan hangat.','Ikan dan cumi-cumi','Moncong runcing, bersiul, dan pandai melompat di atas air','Hewan cerdas yang berkomunikasi dengan suara siulan.'],
];

/* ikon tiap habitat */
$HAB = ['Darat'=>'🌿','Air'=>'🌊','Udara'=>'☁️'];
