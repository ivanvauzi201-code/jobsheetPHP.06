<?php
$menu = [
  [
    "nama" => "Beranda"
  ],
  [
    "nama" => "Berita",
    "subMenu" => [
      [
        "nama" => "Wisata",
        "subMenu" => [
          [
            "nama" => "Pantai"
          ],
          [
            "nama" => "Gunung"
          ]
        ]
      ],
      [
        "nama" => "Kuliner"
      ],
      [
        "nama" => "Hiburan"
      ]
    ]
  ],
  [
    "nama" => "Tentang"
  ],
  [
    "nama" => "Kontak"
  ],
];

// Soal 12: fungsi rekursif (memanggil dirinya sendiri jika ada subMenu)
function tampilkanMenuBertingkat (array $menu) {
  echo "<ul>";
  foreach ($menu as $key => $item) {
    echo "<li>{$item['nama']}";
    if (isset($item['subMenu']) && is_array($item['subMenu'])) {
      tampilkanMenuBertingkat($item['subMenu']);
    }
    echo "</li>";
  }
  echo "</ul>";
}

tampilkanMenuBertingkat($menu);
?>
