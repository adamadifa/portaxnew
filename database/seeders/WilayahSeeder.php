<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $items = array (
  0 => 
  array (
    'kode_wilayah' => 'WBDG000001',
    'nama_wilayah' => 'LEMBANG',
    'kode_cabang' => 'BDG',
  ),
  1 => 
  array (
    'kode_wilayah' => 'WBDG000002',
    'nama_wilayah' => 'BALEENDAH',
    'kode_cabang' => 'BDG',
  ),
  2 => 
  array (
    'kode_wilayah' => 'WBDG000003',
    'nama_wilayah' => 'SOREANG',
    'kode_cabang' => 'BDG',
  ),
  3 => 
  array (
    'kode_wilayah' => 'WBDG000004',
    'nama_wilayah' => 'CARINGIN',
    'kode_cabang' => 'BDG',
  ),
  4 => 
  array (
    'kode_wilayah' => 'WBDG000005',
    'nama_wilayah' => 'SAYATI',
    'kode_cabang' => 'BDG',
  ),
  5 => 
  array (
    'kode_wilayah' => 'WBDG000006',
    'nama_wilayah' => 'CILILIN',
    'kode_cabang' => 'BDG',
  ),
  6 => 
  array (
    'kode_wilayah' => 'WBDG000007',
    'nama_wilayah' => 'CIWIDEY',
    'kode_cabang' => 'BDG',
  ),
  7 => 
  array (
    'kode_wilayah' => 'WBDG000008',
    'nama_wilayah' => 'TANJUNGSARI',
    'kode_cabang' => 'BDG',
  ),
  8 => 
  array (
    'kode_wilayah' => 'WBDG000009',
    'nama_wilayah' => 'CICALENGKA',
    'kode_cabang' => 'BDG',
  ),
  9 => 
  array (
    'kode_wilayah' => 'WBDG000010',
    'nama_wilayah' => 'MAJALAYA',
    'kode_cabang' => 'BDG',
  ),
  10 => 
  array (
    'kode_wilayah' => 'WBDG000011',
    'nama_wilayah' => 'SAGULING',
    'kode_cabang' => 'BDG',
  ),
  11 => 
  array (
    'kode_wilayah' => 'WBDG000012',
    'nama_wilayah' => 'ANTRI',
    'kode_cabang' => 'BDG',
  ),
  12 => 
  array (
    'kode_wilayah' => 'WBDG000013',
    'nama_wilayah' => 'ASTANA ANYAR',
    'kode_cabang' => 'BDG',
  ),
  13 => 
  array (
    'kode_wilayah' => 'WBDG000014',
    'nama_wilayah' => 'ATAS',
    'kode_cabang' => 'BDG',
  ),
  14 => 
  array (
    'kode_wilayah' => 'WBDG000015',
    'nama_wilayah' => 'CIHAPIT',
    'kode_cabang' => 'BDG',
  ),
  15 => 
  array (
    'kode_wilayah' => 'WBDG000016',
    'nama_wilayah' => 'CIPEUYEUM',
    'kode_cabang' => 'BDG',
  ),
  16 => 
  array (
    'kode_wilayah' => 'WBDG000017',
    'nama_wilayah' => 'DIMENSI',
    'kode_cabang' => 'BDG',
  ),
  17 => 
  array (
    'kode_wilayah' => 'WBDG000018',
    'nama_wilayah' => 'CIMINDI',
    'kode_cabang' => 'BDG',
  ),
  18 => 
  array (
    'kode_wilayah' => 'WBDG000019',
    'nama_wilayah' => 'PADALARANG',
    'kode_cabang' => 'BDG',
  ),
  19 => 
  array (
    'kode_wilayah' => 'WBDG000020',
    'nama_wilayah' => 'ANDIR',
    'kode_cabang' => 'BDG',
  ),
  20 => 
  array (
    'kode_wilayah' => 'WBDG000021',
    'nama_wilayah' => 'CIROYOM',
    'kode_cabang' => 'BDG',
  ),
  21 => 
  array (
    'kode_wilayah' => 'WBDG000022',
    'nama_wilayah' => 'CIPARAY',
    'kode_cabang' => 'BDG',
  ),
  22 => 
  array (
    'kode_wilayah' => 'WBDG000023',
    'nama_wilayah' => 'CILEUNYI',
    'kode_cabang' => 'BDG',
  ),
  23 => 
  array (
    'kode_wilayah' => 'WBDG000024',
    'nama_wilayah' => 'GEDEBAGE',
    'kode_cabang' => 'BDG',
  ),
  24 => 
  array (
    'kode_wilayah' => 'WBDG000025',
    'nama_wilayah' => 'SADANG SERANG',
    'kode_cabang' => 'BDG',
  ),
  25 => 
  array (
    'kode_wilayah' => 'WBDG000026',
    'nama_wilayah' => 'LEUWI PANJANG',
    'kode_cabang' => 'BDG',
  ),
  26 => 
  array (
    'kode_wilayah' => 'WBDG000027',
    'nama_wilayah' => 'JUNTI',
    'kode_cabang' => 'BDG',
  ),
  27 => 
  array (
    'kode_wilayah' => 'WBDG000028',
    'nama_wilayah' => 'RANCAMANYAR',
    'kode_cabang' => 'BDG',
  ),
  28 => 
  array (
    'kode_wilayah' => 'WBDG000029',
    'nama_wilayah' => 'CIJERAH',
    'kode_cabang' => 'BDG',
  ),
  29 => 
  array (
    'kode_wilayah' => 'WBDG000030',
    'nama_wilayah' => 'KIARACONDONG',
    'kode_cabang' => 'BDG',
  ),
  30 => 
  array (
    'kode_wilayah' => 'WBDG000031',
    'nama_wilayah' => 'CICADAS',
    'kode_cabang' => 'BDG',
  ),
  31 => 
  array (
    'kode_wilayah' => 'WBDG000032',
    'nama_wilayah' => 'DANGDEUR',
    'kode_cabang' => 'BDG',
  ),
  32 => 
  array (
    'kode_wilayah' => 'WBDG000033',
    'nama_wilayah' => 'PANGALENGAN',
    'kode_cabang' => 'BDG',
  ),
  33 => 
  array (
    'kode_wilayah' => 'WBDG000034',
    'nama_wilayah' => 'BANJARAN',
    'kode_cabang' => 'BDG',
  ),
  34 => 
  array (
    'kode_wilayah' => 'WBDG000035',
    'nama_wilayah' => 'SUCI',
    'kode_cabang' => 'BDG',
  ),
  35 => 
  array (
    'kode_wilayah' => 'WBDG000036',
    'nama_wilayah' => 'CIWASTRA',
    'kode_cabang' => 'BDG',
  ),
  36 => 
  array (
    'kode_wilayah' => 'WBDG000037',
    'nama_wilayah' => 'KORDON',
    'kode_cabang' => 'BDG',
  ),
  37 => 
  array (
    'kode_wilayah' => 'WBDG000038',
    'nama_wilayah' => 'CIPEUNDEUY',
    'kode_cabang' => 'BDG',
  ),
  38 => 
  array (
    'kode_wilayah' => 'WBDG000039',
    'nama_wilayah' => 'CIKALONG',
    'kode_cabang' => 'BDG',
  ),
  39 => 
  array (
    'kode_wilayah' => 'WBDG000040',
    'nama_wilayah' => 'PAMOYANAN',
    'kode_cabang' => 'BDG',
  ),
  40 => 
  array (
    'kode_wilayah' => 'WBDG000041',
    'nama_wilayah' => 'MANGLAYANG',
    'kode_cabang' => 'BDG',
  ),
  41 => 
  array (
    'kode_wilayah' => 'WBDG000042',
    'nama_wilayah' => 'RANCA KALONG',
    'kode_cabang' => 'BDG',
  ),
  42 => 
  array (
    'kode_wilayah' => 'WBDG000043',
    'nama_wilayah' => 'CIBADUYUT',
    'kode_cabang' => 'BDG',
  ),
  43 => 
  array (
    'kode_wilayah' => 'WBDG000044',
    'nama_wilayah' => 'CIHAMPELAS',
    'kode_cabang' => 'BDG',
  ),
  44 => 
  array (
    'kode_wilayah' => 'WBDG000045',
    'nama_wilayah' => 'BTM KOPO',
    'kode_cabang' => 'BDG',
  ),
  45 => 
  array (
    'kode_wilayah' => 'WBDG000046',
    'nama_wilayah' => 'KOPO PERMAI',
    'kode_cabang' => 'BDG',
  ),
  46 => 
  array (
    'kode_wilayah' => 'WBDG000047',
    'nama_wilayah' => 'CIHANJUANG',
    'kode_cabang' => 'BDG',
  ),
  47 => 
  array (
    'kode_wilayah' => 'WBDG000048',
    'nama_wilayah' => 'MARIBAYA',
    'kode_cabang' => 'BDG',
  ),
  48 => 
  array (
    'kode_wilayah' => 'WBDG000049',
    'nama_wilayah' => 'CISIRUNG',
    'kode_cabang' => 'BDG',
  ),
  49 => 
  array (
    'kode_wilayah' => 'WBDG000050',
    'nama_wilayah' => 'BUAH BATU',
    'kode_cabang' => 'BDG',
  ),
  50 => 
  array (
    'kode_wilayah' => 'WBDG000051',
    'nama_wilayah' => 'SAPAN',
    'kode_cabang' => 'BDG',
  ),
  51 => 
  array (
    'kode_wilayah' => 'WBDG000052',
    'nama_wilayah' => 'ARJASARI',
    'kode_cabang' => 'BDG',
  ),
  52 => 
  array (
    'kode_wilayah' => 'WBDG000053',
    'nama_wilayah' => 'NANJUNG',
    'kode_cabang' => 'BDG',
  ),
  53 => 
  array (
    'kode_wilayah' => 'WBDG000054',
    'nama_wilayah' => 'MARGAASIH',
    'kode_cabang' => 'BDG',
  ),
  54 => 
  array (
    'kode_wilayah' => 'WBDG000055',
    'nama_wilayah' => 'SUBANG',
    'kode_cabang' => 'BDG',
  ),
  55 => 
  array (
    'kode_wilayah' => 'WBDG000056',
    'nama_wilayah' => 'RANCAEKEK',
    'kode_cabang' => 'BDG',
  ),
  56 => 
  array (
    'kode_wilayah' => 'WBDG000057',
    'nama_wilayah' => 'ANCOL',
    'kode_cabang' => 'BDG',
  ),
  57 => 
  array (
    'kode_wilayah' => 'WBDG000058',
    'nama_wilayah' => 'KARAWANG',
    'kode_cabang' => 'BDG',
  ),
  58 => 
  array (
    'kode_wilayah' => 'WBDG000059',
    'nama_wilayah' => 'DAGO',
    'kode_cabang' => 'BDG',
  ),
  59 => 
  array (
    'kode_wilayah' => 'WBDG000060',
    'nama_wilayah' => 'CILAME',
    'kode_cabang' => 'BDG',
  ),
  60 => 
  array (
    'kode_wilayah' => 'WBDG000061',
    'nama_wilayah' => 'GEGER KALONG',
    'kode_cabang' => 'BDG',
  ),
  61 => 
  array (
    'kode_wilayah' => 'WBDG000062',
    'nama_wilayah' => 'TAGOG',
    'kode_cabang' => 'BDG',
  ),
  62 => 
  array (
    'kode_wilayah' => 'WBDG000063',
    'nama_wilayah' => 'SURYALAYA',
    'kode_cabang' => 'BDG',
  ),
  63 => 
  array (
    'kode_wilayah' => 'WBDG000064',
    'nama_wilayah' => 'CIMAHI',
    'kode_cabang' => 'BDG',
  ),
  64 => 
  array (
    'kode_wilayah' => 'WBDG000065',
    'nama_wilayah' => 'TALAGA BODAS',
    'kode_cabang' => 'BDG',
  ),
  65 => 
  array (
    'kode_wilayah' => 'WBDG000066',
    'nama_wilayah' => 'UJUNG BERUNG',
    'kode_cabang' => 'BDG',
  ),
  66 => 
  array (
    'kode_wilayah' => 'WBDG000067',
    'nama_wilayah' => 'CIGANITRI',
    'kode_cabang' => 'BDG',
  ),
  67 => 
  array (
    'kode_wilayah' => 'WBDG000068',
    'nama_wilayah' => 'GEMPOL SARI',
    'kode_cabang' => 'BDG',
  ),
  68 => 
  array (
    'kode_wilayah' => 'WBDG000069',
    'nama_wilayah' => 'CEMARA',
    'kode_cabang' => 'BDG',
  ),
  69 => 
  array (
    'kode_wilayah' => 'WBDG000070',
    'nama_wilayah' => 'BATUJAJAR',
    'kode_cabang' => 'BDG',
  ),
  70 => 
  array (
    'kode_wilayah' => 'WBDG000071',
    'nama_wilayah' => 'CITYLINK',
    'kode_cabang' => 'BDG',
  ),
  71 => 
  array (
    'kode_wilayah' => 'WBDG000072',
    'nama_wilayah' => 'CISARANTEN',
    'kode_cabang' => 'BDG',
  ),
  72 => 
  array (
    'kode_wilayah' => 'WBDG000073',
    'nama_wilayah' => 'BABAKAN SARI',
    'kode_cabang' => 'BDG',
  ),
  73 => 
  array (
    'kode_wilayah' => 'WBDG000074',
    'nama_wilayah' => 'MAHMUD',
    'kode_cabang' => 'BDG',
  ),
  74 => 
  array (
    'kode_wilayah' => 'WBDG000075',
    'nama_wilayah' => 'BOJONGSOANG',
    'kode_cabang' => 'BDG',
  ),
  75 => 
  array (
    'kode_wilayah' => 'WBDG000076',
    'nama_wilayah' => 'PADASUKA',
    'kode_cabang' => 'BDG',
  ),
  76 => 
  array (
    'kode_wilayah' => 'WBDG000077',
    'nama_wilayah' => 'PURWAKARTA',
    'kode_cabang' => 'BDG',
  ),
  77 => 
  array (
    'kode_wilayah' => 'WBDG000078',
    'nama_wilayah' => 'LAGADAR',
    'kode_cabang' => 'BDG',
  ),
  78 => 
  array (
    'kode_wilayah' => 'WBDG000079',
    'nama_wilayah' => 'TANI MULYA',
    'kode_cabang' => 'BDG',
  ),
  79 => 
  array (
    'kode_wilayah' => 'WBDG000080',
    'nama_wilayah' => 'CIPADA',
    'kode_cabang' => 'BDG',
  ),
  80 => 
  array (
    'kode_wilayah' => 'WBDG000081',
    'nama_wilayah' => 'RAJAMANDALA',
    'kode_cabang' => 'BDG',
  ),
  81 => 
  array (
    'kode_wilayah' => 'WBDG000082',
    'nama_wilayah' => 'CICAHEUM',
    'kode_cabang' => 'BDG',
  ),
  82 => 
  array (
    'kode_wilayah' => 'WBDG000083',
    'nama_wilayah' => 'PARONGPONG',
    'kode_cabang' => 'BDG',
  ),
  83 => 
  array (
    'kode_wilayah' => 'WBDG000084',
    'nama_wilayah' => 'PALUMBON',
    'kode_cabang' => 'BDG',
  ),
  84 => 
  array (
    'kode_wilayah' => 'WBDG000085',
    'nama_wilayah' => 'PARAKAN',
    'kode_cabang' => 'BDG',
  ),
  85 => 
  array (
    'kode_wilayah' => 'WBDG000086',
    'nama_wilayah' => 'MUNJUL',
    'kode_cabang' => 'BDG',
  ),
  86 => 
  array (
    'kode_wilayah' => 'WBDG000087',
    'nama_wilayah' => 'BATUNUNGGAL',
    'kode_cabang' => 'BDG',
  ),
  87 => 
  array (
    'kode_wilayah' => 'WBDG000088',
    'nama_wilayah' => 'CURUG AGUNG',
    'kode_cabang' => 'BDG',
  ),
  88 => 
  array (
    'kode_wilayah' => 'WBDG000089',
    'nama_wilayah' => 'PERMATA KOPO',
    'kode_cabang' => 'BDG',
  ),
  89 => 
  array (
    'kode_wilayah' => 'WBDG000090',
    'nama_wilayah' => 'KATAPANG',
    'kode_cabang' => 'BDG',
  ),
  90 => 
  array (
    'kode_wilayah' => 'WBDG000091',
    'nama_wilayah' => 'CIMAREME',
    'kode_cabang' => 'BDG',
  ),
  91 => 
  array (
    'kode_wilayah' => 'WBDG000092',
    'nama_wilayah' => 'BALONG GEDE',
    'kode_cabang' => 'BDG',
  ),
  92 => 
  array (
    'kode_wilayah' => 'WBDG000093',
    'nama_wilayah' => 'CIPATAT',
    'kode_cabang' => 'BDG',
  ),
  93 => 
  array (
    'kode_wilayah' => 'WBDG000094',
    'nama_wilayah' => 'PAMENTASAN',
    'kode_cabang' => 'BDG',
  ),
  94 => 
  array (
    'kode_wilayah' => 'WBDG000095',
    'nama_wilayah' => 'CINUNUK',
    'kode_cabang' => 'BDG',
  ),
  95 => 
  array (
    'kode_wilayah' => 'WBDG000096',
    'nama_wilayah' => 'PASAR BARU',
    'kode_cabang' => 'BDG',
  ),
  96 => 
  array (
    'kode_wilayah' => 'WBDG000097',
    'nama_wilayah' => 'SUKAJADI',
    'kode_cabang' => 'BDG',
  ),
  97 => 
  array (
    'kode_wilayah' => 'WBDG000098',
    'nama_wilayah' => 'GADO BANGKONG',
    'kode_cabang' => 'BDG',
  ),
  98 => 
  array (
    'kode_wilayah' => 'WBDG000099',
    'nama_wilayah' => 'HOLIS',
    'kode_cabang' => 'BDG',
  ),
  99 => 
  array (
    'kode_wilayah' => 'WBDG000100',
    'nama_wilayah' => 'CITAPEN',
    'kode_cabang' => 'BDG',
  ),
  100 => 
  array (
    'kode_wilayah' => 'WBDG000101',
    'nama_wilayah' => 'CIKUTRA',
    'kode_cabang' => 'BDG',
  ),
  101 => 
  array (
    'kode_wilayah' => 'WBDG000102',
    'nama_wilayah' => 'SUMEDANG',
    'kode_cabang' => 'BDG',
  ),
  102 => 
  array (
    'kode_wilayah' => 'WBDG000103',
    'nama_wilayah' => 'SEDERHANA',
    'kode_cabang' => 'BDG',
  ),
  103 => 
  array (
    'kode_wilayah' => 'WBDG000104',
    'nama_wilayah' => 'SUKAMANAH',
    'kode_cabang' => 'BDG',
  ),
  104 => 
  array (
    'kode_wilayah' => 'WBDG000105',
    'nama_wilayah' => 'KOSAMBI',
    'kode_cabang' => 'BDG',
  ),
  105 => 
  array (
    'kode_wilayah' => 'WBDG000106',
    'nama_wilayah' => 'KEMBAR',
    'kode_cabang' => 'BDG',
  ),
  106 => 
  array (
    'kode_wilayah' => 'WBDG000107',
    'nama_wilayah' => 'PARAMON',
    'kode_cabang' => 'BDG',
  ),
  107 => 
  array (
    'kode_wilayah' => 'WBDG000108',
    'nama_wilayah' => 'BINONG',
    'kode_cabang' => 'BDG',
  ),
  108 => 
  array (
    'kode_wilayah' => 'WBDG000109',
    'nama_wilayah' => 'PATROL',
    'kode_cabang' => 'BDG',
  ),
  109 => 
  array (
    'kode_wilayah' => 'WBDG000110',
    'nama_wilayah' => 'PASAR RESIK',
    'kode_cabang' => 'BDG',
  ),
  110 => 
  array (
    'kode_wilayah' => 'WBDG000111',
    'nama_wilayah' => 'BLKNG PASAR (PASARBARU)',
    'kode_cabang' => 'BDG',
  ),
  111 => 
  array (
    'kode_wilayah' => 'WBDG000112',
    'nama_wilayah' => 'BABAKAN TAROGONG',
    'kode_cabang' => 'BDG',
  ),
  112 => 
  array (
    'kode_wilayah' => 'WBDG000113',
    'nama_wilayah' => 'CANGKRING',
    'kode_cabang' => 'BDG',
  ),
  113 => 
  array (
    'kode_wilayah' => 'WBDG000114',
    'nama_wilayah' => 'BABAKAN CIPARAY',
    'kode_cabang' => 'BDG',
  ),
  114 => 
  array (
    'kode_wilayah' => 'WBDG000115',
    'nama_wilayah' => 'PACET',
    'kode_cabang' => 'BDG',
  ),
  115 => 
  array (
    'kode_wilayah' => 'WBDG000116',
    'nama_wilayah' => 'ANTAPANI',
    'kode_cabang' => 'BDG',
  ),
  116 => 
  array (
    'kode_wilayah' => 'WBDG000117',
    'nama_wilayah' => 'CIPONGKOR',
    'kode_cabang' => 'BDG',
  ),
  117 => 
  array (
    'kode_wilayah' => 'WBDG000118',
    'nama_wilayah' => 'SINDANGKERTA',
    'kode_cabang' => 'BDG',
  ),
  118 => 
  array (
    'kode_wilayah' => 'WBDG000119',
    'nama_wilayah' => 'SARIJADI/CIBOGO',
    'kode_cabang' => 'BDG',
  ),
  119 => 
  array (
    'kode_wilayah' => 'WBDG000120',
    'nama_wilayah' => 'MARUYUNG',
    'kode_cabang' => 'BDG',
  ),
  120 => 
  array (
    'kode_wilayah' => 'WBDG000121',
    'nama_wilayah' => 'CIBEUREUM',
    'kode_cabang' => 'BDG',
  ),
  121 => 
  array (
    'kode_wilayah' => 'WBDG000122',
    'nama_wilayah' => 'WANGISAGARA',
    'kode_cabang' => 'BDG',
  ),
  122 => 
  array (
    'kode_wilayah' => 'WBGR000001',
    'nama_wilayah' => 'PASAR KEMIRI',
    'kode_cabang' => 'BGR',
  ),
  123 => 
  array (
    'kode_wilayah' => 'WBGR000002',
    'nama_wilayah' => 'CIRACAS',
    'kode_cabang' => 'BGR',
  ),
  124 => 
  array (
    'kode_wilayah' => 'WBGR000003',
    'nama_wilayah' => 'PASAR CIAWI',
    'kode_cabang' => 'BGR',
  ),
  125 => 
  array (
    'kode_wilayah' => 'WBGR000004',
    'nama_wilayah' => 'BABELAN-BEKASI',
    'kode_cabang' => 'BGR',
  ),
  126 => 
  array (
    'kode_wilayah' => 'WBGR000005',
    'nama_wilayah' => 'KLENDER-JAKARTA',
    'kode_cabang' => 'BGR',
  ),
  127 => 
  array (
    'kode_wilayah' => 'WBGR000006',
    'nama_wilayah' => 'PONDOK PETIR',
    'kode_cabang' => 'BGR',
  ),
  128 => 
  array (
    'kode_wilayah' => 'WBGR000007',
    'nama_wilayah' => 'JAKARTA',
    'kode_cabang' => 'BGR',
  ),
  129 => 
  array (
    'kode_wilayah' => 'WBGR000008',
    'nama_wilayah' => 'JATINEGARA',
    'kode_cabang' => 'BGR',
  ),
  130 => 
  array (
    'kode_wilayah' => 'WBGR000009',
    'nama_wilayah' => 'BEKASI',
    'kode_cabang' => 'BGR',
  ),
  131 => 
  array (
    'kode_wilayah' => 'WBGR000010',
    'nama_wilayah' => 'KOTA BUMI',
    'kode_cabang' => 'BGR',
  ),
  132 => 
  array (
    'kode_wilayah' => 'WBGR000011',
    'nama_wilayah' => 'BANGKA',
    'kode_cabang' => 'BGR',
  ),
  133 => 
  array (
    'kode_wilayah' => 'WBGR000012',
    'nama_wilayah' => 'SUKMAJAYA',
    'kode_cabang' => 'BGR',
  ),
  134 => 
  array (
    'kode_wilayah' => 'WBGR000013',
    'nama_wilayah' => 'PASAR CENGKARENG',
    'kode_cabang' => 'BGR',
  ),
  135 => 
  array (
    'kode_wilayah' => 'WBGR000014',
    'nama_wilayah' => 'SERPONG',
    'kode_cabang' => 'BGR',
  ),
  136 => 
  array (
    'kode_wilayah' => 'WBGR000015',
    'nama_wilayah' => 'RIAU - TANJUNG PINANG',
    'kode_cabang' => 'BGR',
  ),
  137 => 
  array (
    'kode_wilayah' => 'WBGR000016',
    'nama_wilayah' => 'KLENDER',
    'kode_cabang' => 'BGR',
  ),
  138 => 
  array (
    'kode_wilayah' => 'WBGR000017',
    'nama_wilayah' => 'BALARAJA',
    'kode_cabang' => 'BGR',
  ),
  139 => 
  array (
    'kode_wilayah' => 'WBGR000018',
    'nama_wilayah' => 'TANGERANG',
    'kode_cabang' => 'BGR',
  ),
  140 => 
  array (
    'kode_wilayah' => 'WBGR000019',
    'nama_wilayah' => 'TAMBUN',
    'kode_cabang' => 'BGR',
  ),
  141 => 
  array (
    'kode_wilayah' => 'WBGR000020',
    'nama_wilayah' => 'MADURA',
    'kode_cabang' => 'BGR',
  ),
  142 => 
  array (
    'kode_wilayah' => 'WBGR000021',
    'nama_wilayah' => 'CIRACAS',
    'kode_cabang' => 'BGR',
  ),
  143 => 
  array (
    'kode_wilayah' => 'WBGR000022',
    'nama_wilayah' => 'SEPATAN',
    'kode_cabang' => 'BGR',
  ),
  144 => 
  array (
    'kode_wilayah' => 'WBGR000023',
    'nama_wilayah' => 'DEPOK',
    'kode_cabang' => 'BGR',
  ),
  145 => 
  array (
    'kode_wilayah' => 'WBGR000024',
    'nama_wilayah' => 'PANCORAN',
    'kode_cabang' => 'BGR',
  ),
  146 => 
  array (
    'kode_wilayah' => 'WBGR000025',
    'nama_wilayah' => 'LENTENG AGUNG',
    'kode_cabang' => 'BGR',
  ),
  147 => 
  array (
    'kode_wilayah' => 'WBGR000026',
    'nama_wilayah' => 'SENTUL-BOGOR',
    'kode_cabang' => 'BGR',
  ),
  148 => 
  array (
    'kode_wilayah' => 'WBGR000027',
    'nama_wilayah' => 'CIKANDE',
    'kode_cabang' => 'BGR',
  ),
  149 => 
  array (
    'kode_wilayah' => 'WBGR000028',
    'nama_wilayah' => 'PASAR MINGGU',
    'kode_cabang' => 'BGR',
  ),
  150 => 
  array (
    'kode_wilayah' => 'WBGR000029',
    'nama_wilayah' => 'CILEUNGSI',
    'kode_cabang' => 'BGR',
  ),
  151 => 
  array (
    'kode_wilayah' => 'WBGR000030',
    'nama_wilayah' => 'BOGOR',
    'kode_cabang' => 'BGR',
  ),
  152 => 
  array (
    'kode_wilayah' => 'WBGR000031',
    'nama_wilayah' => 'PASAR PARUNG',
    'kode_cabang' => 'BGR',
  ),
  153 => 
  array (
    'kode_wilayah' => 'WBGR000032',
    'nama_wilayah' => 'CIOMAS-BOGOR',
    'kode_cabang' => 'BGR',
  ),
  154 => 
  array (
    'kode_wilayah' => 'WBGR000033',
    'nama_wilayah' => 'JAKARTA UTARA',
    'kode_cabang' => 'BGR',
  ),
  155 => 
  array (
    'kode_wilayah' => 'WBGR000034',
    'nama_wilayah' => 'JAKARTA BARAT',
    'kode_cabang' => 'BGR',
  ),
  156 => 
  array (
    'kode_wilayah' => 'WBGR000035',
    'nama_wilayah' => 'BOJONG GEDE',
    'kode_cabang' => 'BGR',
  ),
  157 => 
  array (
    'kode_wilayah' => 'WBGR000036',
    'nama_wilayah' => 'JAKARTA SELATAN',
    'kode_cabang' => 'BGR',
  ),
  158 => 
  array (
    'kode_wilayah' => 'WBGR000037',
    'nama_wilayah' => 'GUNUNG PUTRI-BOGOR',
    'kode_cabang' => 'BGR',
  ),
  159 => 
  array (
    'kode_wilayah' => 'WBGR000038',
    'nama_wilayah' => 'TASIKMALAYA',
    'kode_cabang' => 'BGR',
  ),
  160 => 
  array (
    'kode_wilayah' => 'WBGR000039',
    'nama_wilayah' => 'PASAR SALMUN',
    'kode_cabang' => 'BGR',
  ),
  161 => 
  array (
    'kode_wilayah' => 'WBGR000040',
    'nama_wilayah' => 'PASAR CIKARANG',
    'kode_cabang' => 'BGR',
  ),
  162 => 
  array (
    'kode_wilayah' => 'WBGR000041',
    'nama_wilayah' => 'SENTUL-BABAKAN MADANG',
    'kode_cabang' => 'BGR',
  ),
  163 => 
  array (
    'kode_wilayah' => 'WBGR000042',
    'nama_wilayah' => 'PASAR LEUWILIANG',
    'kode_cabang' => 'BGR',
  ),
  164 => 
  array (
    'kode_wilayah' => 'WBGR000043',
    'nama_wilayah' => 'PASAR BABAKAN MADANG',
    'kode_cabang' => 'BGR',
  ),
  165 => 
  array (
    'kode_wilayah' => 'WBGR000044',
    'nama_wilayah' => 'PASAR KRAMATJATI',
    'kode_cabang' => 'BGR',
  ),
  166 => 
  array (
    'kode_wilayah' => 'WBGR000045',
    'nama_wilayah' => 'PASAR BEKASI',
    'kode_cabang' => 'BGR',
  ),
  167 => 
  array (
    'kode_wilayah' => 'WBGR000046',
    'nama_wilayah' => 'PASAR RANGKAS',
    'kode_cabang' => 'BGR',
  ),
  168 => 
  array (
    'kode_wilayah' => 'WBGR000047',
    'nama_wilayah' => 'PONDOK BAMBU',
    'kode_cabang' => 'BGR',
  ),
  169 => 
  array (
    'kode_wilayah' => 'WBGR000048',
    'nama_wilayah' => 'PASAR KEDOYA',
    'kode_cabang' => 'BGR',
  ),
  170 => 
  array (
    'kode_wilayah' => 'WBGR000049',
    'nama_wilayah' => 'PASAR KRANJI',
    'kode_cabang' => 'BGR',
  ),
  171 => 
  array (
    'kode_wilayah' => 'WBGR000050',
    'nama_wilayah' => 'TANGERANG',
    'kode_cabang' => 'BGR',
  ),
  172 => 
  array (
    'kode_wilayah' => 'WBGR000051',
    'nama_wilayah' => 'CILEDUG',
    'kode_cabang' => 'BGR',
  ),
  173 => 
  array (
    'kode_wilayah' => 'WBGR000052',
    'nama_wilayah' => 'PASAR BANDENG',
    'kode_cabang' => 'BGR',
  ),
  174 => 
  array (
    'kode_wilayah' => 'WBGR000053',
    'nama_wilayah' => 'PASAR SERANG',
    'kode_cabang' => 'BGR',
  ),
  175 => 
  array (
    'kode_wilayah' => 'WBGR000054',
    'nama_wilayah' => 'PONDOK PETIR',
    'kode_cabang' => 'BGR',
  ),
  176 => 
  array (
    'kode_wilayah' => 'WBGR000055',
    'nama_wilayah' => 'SEPATAN',
    'kode_cabang' => 'BGR',
  ),
  177 => 
  array (
    'kode_wilayah' => 'WBGR000056',
    'nama_wilayah' => 'PASAR RANGKAS',
    'kode_cabang' => 'BGR',
  ),
  178 => 
  array (
    'kode_wilayah' => 'WBGR000057',
    'nama_wilayah' => 'PASAR KEMIS',
    'kode_cabang' => 'BGR',
  ),
  179 => 
  array (
    'kode_wilayah' => 'WBGR000058',
    'nama_wilayah' => 'PERUM SERPONG PARK',
    'kode_cabang' => 'BGR',
  ),
  180 => 
  array (
    'kode_wilayah' => 'WBGR000059',
    'nama_wilayah' => 'KOTA BUMI',
    'kode_cabang' => 'BGR',
  ),
  181 => 
  array (
    'kode_wilayah' => 'WBGR000060',
    'nama_wilayah' => 'SERPONG',
    'kode_cabang' => 'BGR',
  ),
  182 => 
  array (
    'kode_wilayah' => 'WBGR000061',
    'nama_wilayah' => 'CIKANDE',
    'kode_cabang' => 'BGR',
  ),
  183 => 
  array (
    'kode_wilayah' => 'WBGR000062',
    'nama_wilayah' => 'PASAR CISOKA',
    'kode_cabang' => 'BGR',
  ),
  184 => 
  array (
    'kode_wilayah' => 'WBGR000063',
    'nama_wilayah' => 'PASAR RANGKAS',
    'kode_cabang' => 'BGR',
  ),
  185 => 
  array (
    'kode_wilayah' => 'WBGR000064',
    'nama_wilayah' => 'SERANG',
    'kode_cabang' => 'BGR',
  ),
  186 => 
  array (
    'kode_wilayah' => 'WBGR000065',
    'nama_wilayah' => 'RANGKAS BITUNG',
    'kode_cabang' => 'BGR',
  ),
  187 => 
  array (
    'kode_wilayah' => 'WBGR000066',
    'nama_wilayah' => 'KOSAMBI - TANGERANG',
    'kode_cabang' => 'BGR',
  ),
  188 => 
  array (
    'kode_wilayah' => 'WBGR000067',
    'nama_wilayah' => 'BALARAJA',
    'kode_cabang' => 'BGR',
  ),
  189 => 
  array (
    'kode_wilayah' => 'WBGR000068',
    'nama_wilayah' => 'SERPONG',
    'kode_cabang' => 'BGR',
  ),
  190 => 
  array (
    'kode_wilayah' => 'WBGR000069',
    'nama_wilayah' => 'SERPONG',
    'kode_cabang' => 'BGR',
  ),
  191 => 
  array (
    'kode_wilayah' => 'WBGR000070',
    'nama_wilayah' => 'TANGGERANG',
    'kode_cabang' => 'BGR',
  ),
  192 => 
  array (
    'kode_wilayah' => 'WBGR000071',
    'nama_wilayah' => 'SERANG BANTEN',
    'kode_cabang' => 'BGR',
  ),
  193 => 
  array (
    'kode_wilayah' => 'WBGR000072',
    'nama_wilayah' => 'SERPONG TANGGERANG',
    'kode_cabang' => 'BGR',
  ),
  194 => 
  array (
    'kode_wilayah' => 'WBGR000073',
    'nama_wilayah' => 'PASAR CIKUPA',
    'kode_cabang' => 'BGR',
  ),
  195 => 
  array (
    'kode_wilayah' => 'WBGR000074',
    'nama_wilayah' => 'CIBUBUR JAKARTA TIMUR',
    'kode_cabang' => 'BGR',
  ),
  196 => 
  array (
    'kode_wilayah' => 'WBGR000075',
    'nama_wilayah' => 'PASAR CIPUTAT',
    'kode_cabang' => 'BGR',
  ),
  197 => 
  array (
    'kode_wilayah' => 'WBGR000076',
    'nama_wilayah' => 'BSD-TANGGERANG',
    'kode_cabang' => 'BGR',
  ),
  198 => 
  array (
    'kode_wilayah' => 'WBGR000077',
    'nama_wilayah' => 'ATANG SANJAYA',
    'kode_cabang' => 'BGR',
  ),
  199 => 
  array (
    'kode_wilayah' => 'WBGR000078',
    'nama_wilayah' => 'KEMANG-BOGOR',
    'kode_cabang' => 'BGR',
  ),
  200 => 
  array (
    'kode_wilayah' => 'WBGR000079',
    'nama_wilayah' => 'JAKARTA TIMUR',
    'kode_cabang' => 'BGR',
  ),
  201 => 
  array (
    'kode_wilayah' => 'WBGR000080',
    'nama_wilayah' => 'CIBINONG',
    'kode_cabang' => 'BGR',
  ),
  202 => 
  array (
    'kode_wilayah' => 'WBGR000081',
    'nama_wilayah' => 'PASAR CIBINONG',
    'kode_cabang' => 'BGR',
  ),
  203 => 
  array (
    'kode_wilayah' => 'WBGR000082',
    'nama_wilayah' => 'PS BOGOR',
    'kode_cabang' => 'BGR',
  ),
  204 => 
  array (
    'kode_wilayah' => 'WBGR000083',
    'nama_wilayah' => 'PS CITEREUP',
    'kode_cabang' => 'BGR',
  ),
  205 => 
  array (
    'kode_wilayah' => 'WBGR000084',
    'nama_wilayah' => 'PS KRESEK',
    'kode_cabang' => 'BGR',
  ),
  206 => 
  array (
    'kode_wilayah' => 'WBGR000085',
    'nama_wilayah' => 'PS ANYAR',
    'kode_cabang' => 'BGR',
  ),
  207 => 
  array (
    'kode_wilayah' => 'WBGR000086',
    'nama_wilayah' => 'PULOGADUNG',
    'kode_cabang' => 'BGR',
  ),
  208 => 
  array (
    'kode_wilayah' => 'WBGR000087',
    'nama_wilayah' => 'PS CIMANGGIS',
    'kode_cabang' => 'BGR',
  ),
  209 => 
  array (
    'kode_wilayah' => 'WBGR000088',
    'nama_wilayah' => 'PS CITAYAM',
    'kode_cabang' => 'BGR',
  ),
  210 => 
  array (
    'kode_wilayah' => 'WBGR000089',
    'nama_wilayah' => 'PS PUCUNG',
    'kode_cabang' => 'BGR',
  ),
  211 => 
  array (
    'kode_wilayah' => 'WBGR000090',
    'nama_wilayah' => 'PS CIPRAK',
    'kode_cabang' => 'BGR',
  ),
  212 => 
  array (
    'kode_wilayah' => 'WBGR000091',
    'nama_wilayah' => 'SALABENDA-BOGOR',
    'kode_cabang' => 'BGR',
  ),
  213 => 
  array (
    'kode_wilayah' => 'WBGR000092',
    'nama_wilayah' => 'KEBAYORAN LAMA',
    'kode_cabang' => 'BGR',
  ),
  214 => 
  array (
    'kode_wilayah' => 'WBGR000093',
    'nama_wilayah' => 'JAKARTA PUSAT',
    'kode_cabang' => 'BGR',
  ),
  215 => 
  array (
    'kode_wilayah' => 'WBGR000094',
    'nama_wilayah' => 'TIGARAKSA',
    'kode_cabang' => 'BGR',
  ),
  216 => 
  array (
    'kode_wilayah' => 'WBGR000095',
    'nama_wilayah' => 'PS CURUG',
    'kode_cabang' => 'BGR',
  ),
  217 => 
  array (
    'kode_wilayah' => 'WBGR000096',
    'nama_wilayah' => 'PAMULANG',
    'kode_cabang' => 'BGR',
  ),
  218 => 
  array (
    'kode_wilayah' => 'WBGR000097',
    'nama_wilayah' => 'KEBUN JERUK',
    'kode_cabang' => 'BGR',
  ),
  219 => 
  array (
    'kode_wilayah' => 'WBGR000098',
    'nama_wilayah' => 'MANGGARAI-JAKARTA',
    'kode_cabang' => 'BGR',
  ),
  220 => 
  array (
    'kode_wilayah' => 'WBGR000099',
    'nama_wilayah' => 'PS CARIU',
    'kode_cabang' => 'BGR',
  ),
  221 => 
  array (
    'kode_wilayah' => 'WBGR000100',
    'nama_wilayah' => 'PANDEGLANG',
    'kode_cabang' => 'BGR',
  ),
  222 => 
  array (
    'kode_wilayah' => 'WBGR000101',
    'nama_wilayah' => 'KRANGGAN',
    'kode_cabang' => 'BGR',
  ),
  223 => 
  array (
    'kode_wilayah' => 'WBGR000102',
    'nama_wilayah' => 'SUMATRA UTARA',
    'kode_cabang' => 'BGR',
  ),
  224 => 
  array (
    'kode_wilayah' => 'WBGR000103',
    'nama_wilayah' => 'RAWAMANGUN',
    'kode_cabang' => 'BGR',
  ),
  225 => 
  array (
    'kode_wilayah' => 'WBGR000104',
    'nama_wilayah' => 'TENJO',
    'kode_cabang' => 'BGR',
  ),
  226 => 
  array (
    'kode_wilayah' => 'WBGR000105',
    'nama_wilayah' => 'PS CISARUA',
    'kode_cabang' => 'BGR',
  ),
  227 => 
  array (
    'kode_wilayah' => 'WBGR000106',
    'nama_wilayah' => 'JONGGOL',
    'kode_cabang' => 'BGR',
  ),
  228 => 
  array (
    'kode_wilayah' => 'WBGR000107',
    'nama_wilayah' => 'CILODONG',
    'kode_cabang' => 'BGR',
  ),
  229 => 
  array (
    'kode_wilayah' => 'WBGR000108',
    'nama_wilayah' => 'PS MUSI',
    'kode_cabang' => 'BGR',
  ),
  230 => 
  array (
    'kode_wilayah' => 'WBGR000109',
    'nama_wilayah' => 'CIMANDE',
    'kode_cabang' => 'BGR',
  ),
  231 => 
  array (
    'kode_wilayah' => 'WBGR000110',
    'nama_wilayah' => 'PS CIKRETEG',
    'kode_cabang' => 'BGR',
  ),
  232 => 
  array (
    'kode_wilayah' => 'WBGR000111',
    'nama_wilayah' => 'MEDAN',
    'kode_cabang' => 'BGR',
  ),
  233 => 
  array (
    'kode_wilayah' => 'WBGR000112',
    'nama_wilayah' => 'PASAR CARINGIN',
    'kode_cabang' => 'BGR',
  ),
  234 => 
  array (
    'kode_wilayah' => 'WBGR000113',
    'nama_wilayah' => 'CIHIDEUNG',
    'kode_cabang' => 'BGR',
  ),
  235 => 
  array (
    'kode_wilayah' => 'WBGR000114',
    'nama_wilayah' => 'PS DRAMAGA',
    'kode_cabang' => 'BGR',
  ),
  236 => 
  array (
    'kode_wilayah' => 'WBGR000115',
    'nama_wilayah' => 'CIAMPEA',
    'kode_cabang' => 'BGR',
  ),
  237 => 
  array (
    'kode_wilayah' => 'WBGR000116',
    'nama_wilayah' => 'PS RUMPUT',
    'kode_cabang' => 'BGR',
  ),
  238 => 
  array (
    'kode_wilayah' => 'WBGR000117',
    'nama_wilayah' => 'PS PONDOK LABU',
    'kode_cabang' => 'BGR',
  ),
  239 => 
  array (
    'kode_wilayah' => 'WBGR000118',
    'nama_wilayah' => 'PS CISEENG',
    'kode_cabang' => 'BGR',
  ),
  240 => 
  array (
    'kode_wilayah' => 'WBGR000119',
    'nama_wilayah' => 'CIKARANG',
    'kode_cabang' => 'BGR',
  ),
  241 => 
  array (
    'kode_wilayah' => 'WBGR000120',
    'nama_wilayah' => 'LAMPUNG',
    'kode_cabang' => 'BGR',
  ),
  242 => 
  array (
    'kode_wilayah' => 'WBGR000121',
    'nama_wilayah' => 'CIGOMBONG',
    'kode_cabang' => 'BGR',
  ),
  243 => 
  array (
    'kode_wilayah' => 'WBGR000122',
    'nama_wilayah' => 'BDB',
    'kode_cabang' => 'BGR',
  ),
  244 => 
  array (
    'kode_wilayah' => 'WBGR000123',
    'nama_wilayah' => 'BNR',
    'kode_cabang' => 'BGR',
  ),
  245 => 
  array (
    'kode_wilayah' => 'WBGR000124',
    'nama_wilayah' => 'PONDOK GEDE',
    'kode_cabang' => 'BGR',
  ),
  246 => 
  array (
    'kode_wilayah' => 'WBGR000125',
    'nama_wilayah' => 'JL. RAYA TAPOS',
    'kode_cabang' => 'BGR',
  ),
  247 => 
  array (
    'kode_wilayah' => 'WBGR000126',
    'nama_wilayah' => 'CIJERUK',
    'kode_cabang' => 'BGR',
  ),
  248 => 
  array (
    'kode_wilayah' => 'WBGR000127',
    'nama_wilayah' => 'BANTAR GEBANG BEKASI',
    'kode_cabang' => 'BGR',
  ),
  249 => 
  array (
    'kode_wilayah' => 'WBGR000128',
    'nama_wilayah' => 'CENGKARENG',
    'kode_cabang' => 'BGR',
  ),
  250 => 
  array (
    'kode_wilayah' => 'WBGR000129',
    'nama_wilayah' => 'BATAM',
    'kode_cabang' => 'BGR',
  ),
  251 => 
  array (
    'kode_wilayah' => 'WBGR000130',
    'nama_wilayah' => 'SUMATRA BARAT',
    'kode_cabang' => 'BGR',
  ),
  252 => 
  array (
    'kode_wilayah' => 'WBGR000131',
    'nama_wilayah' => 'PS CISALAK',
    'kode_cabang' => 'BGR',
  ),
  253 => 
  array (
    'kode_wilayah' => 'WBGR000132',
    'nama_wilayah' => 'SUMATRA SELATAN',
    'kode_cabang' => 'BGR',
  ),
  254 => 
  array (
    'kode_wilayah' => 'WBGR000133',
    'nama_wilayah' => 'PEKAN BARU - RIAU',
    'kode_cabang' => 'BGR',
  ),
  255 => 
  array (
    'kode_wilayah' => 'WBGR000134',
    'nama_wilayah' => 'KARAWANG',
    'kode_cabang' => 'BGR',
  ),
  256 => 
  array (
    'kode_wilayah' => 'WBGR000135',
    'nama_wilayah' => 'NUSA TENGGARA BARAT',
    'kode_cabang' => 'BGR',
  ),
  257 => 
  array (
    'kode_wilayah' => 'WBGR000136',
    'nama_wilayah' => 'GANDOANG',
    'kode_cabang' => 'BGR',
  ),
  258 => 
  array (
    'kode_wilayah' => 'WBGR000137',
    'nama_wilayah' => 'KLAPANUNGGAL',
    'kode_cabang' => 'BGR',
  ),
  259 => 
  array (
    'kode_wilayah' => 'WBGR000138',
    'nama_wilayah' => 'CIANGSANA',
    'kode_cabang' => 'BGR',
  ),
  260 => 
  array (
    'kode_wilayah' => 'WBGR000139',
    'nama_wilayah' => 'PS POCONG',
    'kode_cabang' => 'BGR',
  ),
  261 => 
  array (
    'kode_wilayah' => 'WBGR000140',
    'nama_wilayah' => 'PS BOJONG KULUR',
    'kode_cabang' => 'BGR',
  ),
  262 => 
  array (
    'kode_wilayah' => 'WBGR000141',
    'nama_wilayah' => 'PS WANAHERANG',
    'kode_cabang' => 'BGR',
  ),
  263 => 
  array (
    'kode_wilayah' => 'WBGR000142',
    'nama_wilayah' => 'SUKA MAKMUR',
    'kode_cabang' => 'BGR',
  ),
  264 => 
  array (
    'kode_wilayah' => 'WBGR000143',
    'nama_wilayah' => 'NAROGONG',
    'kode_cabang' => 'BGR',
  ),
  265 => 
  array (
    'kode_wilayah' => 'WBGR000144',
    'nama_wilayah' => 'PS CUMPOK',
    'kode_cabang' => 'BGR',
  ),
  266 => 
  array (
    'kode_wilayah' => 'WBGR000145',
    'nama_wilayah' => 'CISAUK',
    'kode_cabang' => 'BGR',
  ),
  267 => 
  array (
    'kode_wilayah' => 'WBGR000146',
    'nama_wilayah' => 'BATU TULIS',
    'kode_cabang' => 'BGR',
  ),
  268 => 
  array (
    'kode_wilayah' => 'WBGR000147',
    'nama_wilayah' => 'GUNUNG SINDUR',
    'kode_cabang' => 'BGR',
  ),
  269 => 
  array (
    'kode_wilayah' => 'WBGR000148',
    'nama_wilayah' => 'SUBANG',
    'kode_cabang' => 'BGR',
  ),
  270 => 
  array (
    'kode_wilayah' => 'WBGR000149',
    'nama_wilayah' => 'CILUAR',
    'kode_cabang' => 'BGR',
  ),
  271 => 
  array (
    'kode_wilayah' => 'WBGR000150',
    'nama_wilayah' => 'WARUNG JAMBU',
    'kode_cabang' => 'BGR',
  ),
  272 => 
  array (
    'kode_wilayah' => 'WBGR000151',
    'nama_wilayah' => 'BENGKULU',
    'kode_cabang' => 'BGR',
  ),
  273 => 
  array (
    'kode_wilayah' => 'WBGR000152',
    'nama_wilayah' => 'PAMIJAHAN - PARABAKTI',
    'kode_cabang' => 'BGR',
  ),
  274 => 
  array (
    'kode_wilayah' => 'WBGR000153',
    'nama_wilayah' => 'JASINGA',
    'kode_cabang' => 'BGR',
  ),
  275 => 
  array (
    'kode_wilayah' => 'WBGR000154',
    'nama_wilayah' => 'PASAR REBO',
    'kode_cabang' => 'BGR',
  ),
  276 => 
  array (
    'kode_wilayah' => 'WBGR000155',
    'nama_wilayah' => 'CIMAHPAR',
    'kode_cabang' => 'BGR',
  ),
  277 => 
  array (
    'kode_wilayah' => 'WBGR000156',
    'nama_wilayah' => 'KALIMANTAN BARAT',
    'kode_cabang' => 'BGR',
  ),
  278 => 
  array (
    'kode_wilayah' => 'WBGR000157',
    'nama_wilayah' => 'KEMAYORAN',
    'kode_cabang' => 'BGR',
  ),
  279 => 
  array (
    'kode_wilayah' => 'WBGR000158',
    'nama_wilayah' => 'JAMBI',
    'kode_cabang' => 'BGR',
  ),
  280 => 
  array (
    'kode_wilayah' => 'WBGR000159',
    'nama_wilayah' => 'EMPANG',
    'kode_cabang' => 'BGR',
  ),
  281 => 
  array (
    'kode_wilayah' => 'WBGR000160',
    'nama_wilayah' => 'TANAH DATAR SUMATERA BARAT',
    'kode_cabang' => 'BGR',
  ),
  282 => 
  array (
    'kode_wilayah' => 'WBGR000161',
    'nama_wilayah' => 'KALIMANTAN',
    'kode_cabang' => 'BGR',
  ),
  283 => 
  array (
    'kode_wilayah' => 'WBGR000162',
    'nama_wilayah' => 'GUNUNG SINDUR',
    'kode_cabang' => 'BGR',
  ),
  284 => 
  array (
    'kode_wilayah' => 'WBGR000163',
    'nama_wilayah' => 'PASAR PASIR MUNCANG',
    'kode_cabang' => 'BGR',
  ),
  285 => 
  array (
    'kode_wilayah' => 'WBGR000164',
    'nama_wilayah' => 'CITEREUP',
    'kode_cabang' => 'BGR',
  ),
  286 => 
  array (
    'kode_wilayah' => 'WBGR000165',
    'nama_wilayah' => 'CIKEAS GUNUNG PUTRI',
    'kode_cabang' => 'BGR',
  ),
  287 => 
  array (
    'kode_wilayah' => 'WBGR000166',
    'nama_wilayah' => 'CIAPUS BOGOR',
    'kode_cabang' => 'BGR',
  ),
  288 => 
  array (
    'kode_wilayah' => 'WBGR000167',
    'nama_wilayah' => 'PASAR SUKASARI',
    'kode_cabang' => 'BGR',
  ),
  289 => 
  array (
    'kode_wilayah' => 'WBGR000168',
    'nama_wilayah' => 'PASAR PARUNG PANJANG',
    'kode_cabang' => 'BGR',
  ),
  290 => 
  array (
    'kode_wilayah' => 'WBGR000169',
    'nama_wilayah' => 'PASAR CISANGKAL RUMPIN',
    'kode_cabang' => 'BGR',
  ),
  291 => 
  array (
    'kode_wilayah' => 'WBGR000170',
    'nama_wilayah' => 'LEUWILIANG',
    'kode_cabang' => 'BGR',
  ),
  292 => 
  array (
    'kode_wilayah' => 'WBGR000174',
    'nama_wilayah' => 'GUNUNG PANCAR',
    'kode_cabang' => 'BGR',
  ),
  293 => 
  array (
    'kode_wilayah' => 'WBGR000175',
    'nama_wilayah' => 'Bangka Belitung',
    'kode_cabang' => 'BGR',
  ),
  294 => 
  array (
    'kode_wilayah' => 'WBKI000001',
    'nama_wilayah' => 'KAB. BEKASI - SETU',
    'kode_cabang' => 'BKI',
  ),
  295 => 
  array (
    'kode_wilayah' => 'WBKI000002',
    'nama_wilayah' => 'KOTA BEKASI - RAWALUMBU',
    'kode_cabang' => 'BKI',
  ),
  296 => 
  array (
    'kode_wilayah' => 'WBKI000003',
    'nama_wilayah' => 'KAB. BEKASI - BABELAN',
    'kode_cabang' => 'BKI',
  ),
  297 => 
  array (
    'kode_wilayah' => 'WBKI000004',
    'nama_wilayah' => 'JAKARTA TIMUR - JATINEGARA',
    'kode_cabang' => 'BKI',
  ),
  298 => 
  array (
    'kode_wilayah' => 'WBKI000005',
    'nama_wilayah' => 'KOTA BEKASI - BANTARGEBANG',
    'kode_cabang' => 'BKI',
  ),
  299 => 
  array (
    'kode_wilayah' => 'WBKI000006',
    'nama_wilayah' => 'KAB. BEKASI - CIKARANG SELATAN',
    'kode_cabang' => 'BKI',
  ),
  300 => 
  array (
    'kode_wilayah' => 'WBKI000007',
    'nama_wilayah' => 'JAKARTA TIMUR - PULOGADUNG',
    'kode_cabang' => 'BKI',
  ),
  301 => 
  array (
    'kode_wilayah' => 'WBKI000008',
    'nama_wilayah' => 'JAKARTA TIMUR - CAKUNG',
    'kode_cabang' => 'BKI',
  ),
  302 => 
  array (
    'kode_wilayah' => 'WBKI000009',
    'nama_wilayah' => 'KAB. BEKASI - TAMBUN SELATAN',
    'kode_cabang' => 'BKI',
  ),
  303 => 
  array (
    'kode_wilayah' => 'WBKI000010',
    'nama_wilayah' => 'KOTA BEKASI - BEKASI UTARA',
    'kode_cabang' => 'BKI',
  ),
  304 => 
  array (
    'kode_wilayah' => 'WBKI000011',
    'nama_wilayah' => 'KOTA BEKASI - BEKASI TIMUR',
    'kode_cabang' => 'BKI',
  ),
  305 => 
  array (
    'kode_wilayah' => 'WBKI000012',
    'nama_wilayah' => 'KOTA BEKASI - BEKASI BARAT',
    'kode_cabang' => 'BKI',
  ),
  306 => 
  array (
    'kode_wilayah' => 'WBKI000013',
    'nama_wilayah' => 'KOTA BEKASI - BEKASI SELATAN',
    'kode_cabang' => 'BKI',
  ),
  307 => 
  array (
    'kode_wilayah' => 'WBKI000014',
    'nama_wilayah' => 'KOTA BEKASI - MEDAN SATRIA',
    'kode_cabang' => 'BKI',
  ),
  308 => 
  array (
    'kode_wilayah' => 'WBKI000015',
    'nama_wilayah' => 'KOTA BEKASI - PONDOK GEDE',
    'kode_cabang' => 'BKI',
  ),
  309 => 
  array (
    'kode_wilayah' => 'WBKI000016',
    'nama_wilayah' => 'KOTA BEKASI - JATIASIH',
    'kode_cabang' => 'BKI',
  ),
  310 => 
  array (
    'kode_wilayah' => 'WBKI000017',
    'nama_wilayah' => 'KOTA BEKASI - JATISAMPURNA',
    'kode_cabang' => 'BKI',
  ),
  311 => 
  array (
    'kode_wilayah' => 'WBKI000018',
    'nama_wilayah' => 'KOTA BEKASI - MUSTIKA JAYA',
    'kode_cabang' => 'BKI',
  ),
  312 => 
  array (
    'kode_wilayah' => 'WBKI000019',
    'nama_wilayah' => 'KOTA BEKASI - PONDOK MELATI',
    'kode_cabang' => 'BKI',
  ),
  313 => 
  array (
    'kode_wilayah' => 'WBKI000020',
    'nama_wilayah' => 'JAKARTA UTARA - KELAPA GADING',
    'kode_cabang' => 'BKI',
  ),
  314 => 
  array (
    'kode_wilayah' => 'WBKI000021',
    'nama_wilayah' => 'KAB. BEKASI - SERANG BARU',
    'kode_cabang' => 'BKI',
  ),
  315 => 
  array (
    'kode_wilayah' => 'WBKI000022',
    'nama_wilayah' => 'KAB. BEKASI - CIKARANG PUSAT',
    'kode_cabang' => 'BKI',
  ),
  316 => 
  array (
    'kode_wilayah' => 'WBKI000023',
    'nama_wilayah' => 'KAB. BEKASI - CIBARUSAH',
    'kode_cabang' => 'BKI',
  ),
  317 => 
  array (
    'kode_wilayah' => 'WBKI000024',
    'nama_wilayah' => 'KAB. BEKASI - CIKARANG TIMUR',
    'kode_cabang' => 'BKI',
  ),
  318 => 
  array (
    'kode_wilayah' => 'WBKI000025',
    'nama_wilayah' => 'KAB. BEKASI - KEDUNGWARINGIN',
    'kode_cabang' => 'BKI',
  ),
  319 => 
  array (
    'kode_wilayah' => 'WBKI000026',
    'nama_wilayah' => 'KAB. BEKASI - CIKARANG UTARA',
    'kode_cabang' => 'BKI',
  ),
  320 => 
  array (
    'kode_wilayah' => 'WBKI000027',
    'nama_wilayah' => 'KAB. BEKASI - KARANG BAHAGIA',
    'kode_cabang' => 'BKI',
  ),
  321 => 
  array (
    'kode_wilayah' => 'WBKI000028',
    'nama_wilayah' => 'KAB. BEKASI - CIBITUNG',
    'kode_cabang' => 'BKI',
  ),
  322 => 
  array (
    'kode_wilayah' => 'WBKI000029',
    'nama_wilayah' => 'KAB. BEKASI - CIKARANG BARAT',
    'kode_cabang' => 'BKI',
  ),
  323 => 
  array (
    'kode_wilayah' => 'WBKI000030',
    'nama_wilayah' => 'KAB. BEKASI - TAMBUN UTARA',
    'kode_cabang' => 'BKI',
  ),
  324 => 
  array (
    'kode_wilayah' => 'WBKI000031',
    'nama_wilayah' => 'KAB. BEKASI - TARUMAJAYA',
    'kode_cabang' => 'BKI',
  ),
  325 => 
  array (
    'kode_wilayah' => 'WBKI000032',
    'nama_wilayah' => 'KAB. BEKASI - TAMBELANG',
    'kode_cabang' => 'BKI',
  ),
  326 => 
  array (
    'kode_wilayah' => 'WBKI000033',
    'nama_wilayah' => 'KAB. BEKASI - SUKAWANGI',
    'kode_cabang' => 'BKI',
  ),
  327 => 
  array (
    'kode_wilayah' => 'WBKI000034',
    'nama_wilayah' => 'KAB. BEKASI - SUKATANI',
    'kode_cabang' => 'BKI',
  ),
  328 => 
  array (
    'kode_wilayah' => 'WBKI000035',
    'nama_wilayah' => 'JAKARTA TIMUR - MAKASAR',
    'kode_cabang' => 'BKI',
  ),
  329 => 
  array (
    'kode_wilayah' => 'WBKI000036',
    'nama_wilayah' => 'JAKARTA TIMUR - CIPAYUNG',
    'kode_cabang' => 'BKI',
  ),
  330 => 
  array (
    'kode_wilayah' => 'WBKI000037',
    'nama_wilayah' => 'JAKARTA TIMUR - DUREN SAWIT',
    'kode_cabang' => 'BKI',
  ),
  331 => 
  array (
    'kode_wilayah' => 'WBKI000038',
    'nama_wilayah' => 'JAKARTA TIMUR - CIRACAS',
    'kode_cabang' => 'BKI',
  ),
  332 => 
  array (
    'kode_wilayah' => 'WBKI000039',
    'nama_wilayah' => 'JAKARTA TIMUR - KRAMAT JATI',
    'kode_cabang' => 'BKI',
  ),
  333 => 
  array (
    'kode_wilayah' => 'WBKI000040',
    'nama_wilayah' => 'JAKARTA UTARA - CILINCING',
    'kode_cabang' => 'BKI',
  ),
  334 => 
  array (
    'kode_wilayah' => 'WBKI000041',
    'nama_wilayah' => 'JAKARTA UTARA-TANJUNG PRIOK',
    'kode_cabang' => 'BKI',
  ),
  335 => 
  array (
    'kode_wilayah' => 'WBKI000042',
    'nama_wilayah' => 'KAB. KARAWANG - BANYUSARI',
    'kode_cabang' => 'BKI',
  ),
  336 => 
  array (
    'kode_wilayah' => 'WBKI000043',
    'nama_wilayah' => 'KAB. KARAWANG - BATUJAYA',
    'kode_cabang' => 'BKI',
  ),
  337 => 
  array (
    'kode_wilayah' => 'WBKI000046',
    'nama_wilayah' => 'KAB. KARAWANG - CIKAMPEK',
    'kode_cabang' => 'BKI',
  ),
  338 => 
  array (
    'kode_wilayah' => 'WBKI000048',
    'nama_wilayah' => 'KAB. KARAWANG - CILAMAYA WETAN',
    'kode_cabang' => 'BKI',
  ),
  339 => 
  array (
    'kode_wilayah' => 'WBKI000050',
    'nama_wilayah' => 'KAB. KARAWANG - JATISARI',
    'kode_cabang' => 'BKI',
  ),
  340 => 
  array (
    'kode_wilayah' => 'WBKI000052',
    'nama_wilayah' => 'KAB. PURWAKARTA - JATILUHUR',
    'kode_cabang' => 'BKI',
  ),
  341 => 
  array (
    'kode_wilayah' => 'WBKI000054',
    'nama_wilayah' => 'KAB. PURWAKARTA - MANIIS',
    'kode_cabang' => 'BKI',
  ),
  342 => 
  array (
    'kode_wilayah' => 'WBKI000056',
    'nama_wilayah' => 'KAB. PURWAKARTA - PLERED',
    'kode_cabang' => 'BKI',
  ),
  343 => 
  array (
    'kode_wilayah' => 'WBKI000057',
    'nama_wilayah' => 'KAB. PURWAKARTA - SUKATANI',
    'kode_cabang' => 'BKI',
  ),
  344 => 
  array (
    'kode_wilayah' => 'WBKI000058',
    'nama_wilayah' => 'KAB. PURWAKARTA - DARANGDAN',
    'kode_cabang' => 'BKI',
  ),
  345 => 
  array (
    'kode_wilayah' => 'WBKI000059',
    'nama_wilayah' => 'KAB. PURWAKARTA - BOJONG',
    'kode_cabang' => 'BKI',
  ),
  346 => 
  array (
    'kode_wilayah' => 'WBKI000060',
    'nama_wilayah' => 'KAB. PURWAKARTA - WANAYASA',
    'kode_cabang' => 'BKI',
  ),
  347 => 
  array (
    'kode_wilayah' => 'WBKI000064',
    'nama_wilayah' => 'KAB. PURWAKARTA - PURWAKARTA',
    'kode_cabang' => 'BKI',
  ),
  348 => 
  array (
    'kode_wilayah' => 'WBKI000066',
    'nama_wilayah' => 'KAB. PURWAKARTA - CAMPAKA',
    'kode_cabang' => 'BKI',
  ),
  349 => 
  array (
    'kode_wilayah' => 'WBKI000067',
    'nama_wilayah' => 'KAB. PURWAKARTA - CIBATU',
    'kode_cabang' => 'BKI',
  ),
  350 => 
  array (
    'kode_wilayah' => 'WBKI000068',
    'nama_wilayah' => 'KAB. PURWAKARTA - BUNGURSARI',
    'kode_cabang' => 'BKI',
  ),
  351 => 
  array (
    'kode_wilayah' => 'WBKI000071',
    'nama_wilayah' => 'KAB. SUBANG - CIASEM',
    'kode_cabang' => 'BKI',
  ),
  352 => 
  array (
    'kode_wilayah' => 'WBKI000081',
    'nama_wilayah' => 'KAB. SUBANG - JALANCAGAK',
    'kode_cabang' => 'BKI',
  ),
  353 => 
  array (
    'kode_wilayah' => 'WBKI000085',
    'nama_wilayah' => 'KAB. SUBANG - PABUARAN',
    'kode_cabang' => 'BKI',
  ),
  354 => 
  array (
    'kode_wilayah' => 'WBKI000090',
    'nama_wilayah' => 'KAB. SUBANG - PURWADADI',
    'kode_cabang' => 'BKI',
  ),
  355 => 
  array (
    'kode_wilayah' => 'WBKI000095',
    'nama_wilayah' => 'KAB. SUBANG - SUBANG KOTA',
    'kode_cabang' => 'BKI',
  ),
  356 => 
  array (
    'kode_wilayah' => 'WBKI000099',
    'nama_wilayah' => 'KAB. KARAWANG - KRW BARAT',
    'kode_cabang' => 'BKI',
  ),
  357 => 
  array (
    'kode_wilayah' => 'WBKI000100',
    'nama_wilayah' => 'KAB. KARAWANG -  KRW TIMUR',
    'kode_cabang' => 'BKI',
  ),
  358 => 
  array (
    'kode_wilayah' => 'WBKI000101',
    'nama_wilayah' => 'KAB. KARAWANG - KLARI',
    'kode_cabang' => 'BKI',
  ),
  359 => 
  array (
    'kode_wilayah' => 'WBKI000102',
    'nama_wilayah' => 'KAB. KARAWANG - KOTABARU',
    'kode_cabang' => 'BKI',
  ),
  360 => 
  array (
    'kode_wilayah' => 'WBKI000105',
    'nama_wilayah' => 'KAB. KARAWANG - MAJALAYA',
    'kode_cabang' => 'BKI',
  ),
  361 => 
  array (
    'kode_wilayah' => 'WBKI000110',
    'nama_wilayah' => 'KAB. KARAWANG - RAWAMERTA',
    'kode_cabang' => 'BKI',
  ),
  362 => 
  array (
    'kode_wilayah' => 'WBKI000111',
    'nama_wilayah' => 'KAB. KARAWANG - RENGASDENGKLOK',
    'kode_cabang' => 'BKI',
  ),
  363 => 
  array (
    'kode_wilayah' => 'WBKI000115',
    'nama_wilayah' => 'KAB. KARAWANG - TELUKJAMBE TMR',
    'kode_cabang' => 'BKI',
  ),
  364 => 
  array (
    'kode_wilayah' => 'WBTN000001',
    'nama_wilayah' => 'MAJA',
    'kode_cabang' => 'BTN',
  ),
  365 => 
  array (
    'kode_wilayah' => 'WBTN000002',
    'nama_wilayah' => 'PASAR ADIYASA',
    'kode_cabang' => 'BTN',
  ),
  366 => 
  array (
    'kode_wilayah' => 'WBTN000003',
    'nama_wilayah' => 'PASAR KRONJO',
    'kode_cabang' => 'BTN',
  ),
  367 => 
  array (
    'kode_wilayah' => 'WBTN000004',
    'nama_wilayah' => 'BANTEN',
    'kode_cabang' => 'BTN',
  ),
  368 => 
  array (
    'kode_wilayah' => 'WBTN000005',
    'nama_wilayah' => 'KRANGGOT',
    'kode_cabang' => 'BTN',
  ),
  369 => 
  array (
    'kode_wilayah' => 'WBTN000006',
    'nama_wilayah' => 'CIKANDE',
    'kode_cabang' => 'BTN',
  ),
  370 => 
  array (
    'kode_wilayah' => 'WBTN000007',
    'nama_wilayah' => 'PASAR TIGARAKSA',
    'kode_cabang' => 'BTN',
  ),
  371 => 
  array (
    'kode_wilayah' => 'WBTN000008',
    'nama_wilayah' => 'KASEMEN',
    'kode_cabang' => 'BTN',
  ),
  372 => 
  array (
    'kode_wilayah' => 'WBTN000009',
    'nama_wilayah' => 'PASAR KEMIS',
    'kode_cabang' => 'BTN',
  ),
  373 => 
  array (
    'kode_wilayah' => 'WBTN000010',
    'nama_wilayah' => 'PASAR SENTIONG',
    'kode_cabang' => 'BTN',
  ),
  374 => 
  array (
    'kode_wilayah' => 'WBTN000011',
    'nama_wilayah' => 'PASAR PETIR',
    'kode_cabang' => 'BTN',
  ),
  375 => 
  array (
    'kode_wilayah' => 'WBTN000012',
    'nama_wilayah' => 'PAMARAYAN',
    'kode_cabang' => 'BTN',
  ),
  376 => 
  array (
    'kode_wilayah' => 'WBTN000013',
    'nama_wilayah' => 'PASAR BOROK',
    'kode_cabang' => 'BTN',
  ),
  377 => 
  array (
    'kode_wilayah' => 'WBTN000014',
    'nama_wilayah' => 'PASAR KARANGANTU',
    'kode_cabang' => 'BTN',
  ),
  378 => 
  array (
    'kode_wilayah' => 'WBTN000015',
    'nama_wilayah' => 'RAU',
    'kode_cabang' => 'BTN',
  ),
  379 => 
  array (
    'kode_wilayah' => 'WBTN000016',
    'nama_wilayah' => 'BAROS',
    'kode_cabang' => 'BTN',
  ),
  380 => 
  array (
    'kode_wilayah' => 'WBTN000017',
    'nama_wilayah' => 'RANGKASBITUNG',
    'kode_cabang' => 'BTN',
  ),
  381 => 
  array (
    'kode_wilayah' => 'WBTN000018',
    'nama_wilayah' => 'PASAR SAMPAY',
    'kode_cabang' => 'BTN',
  ),
  382 => 
  array (
    'kode_wilayah' => 'WBTN000019',
    'nama_wilayah' => 'CIRUAS',
    'kode_cabang' => 'BTN',
  ),
  383 => 
  array (
    'kode_wilayah' => 'WBTN000020',
    'nama_wilayah' => 'SERANG',
    'kode_cabang' => 'BTN',
  ),
  384 => 
  array (
    'kode_wilayah' => 'WBTN000021',
    'nama_wilayah' => 'PASAR TAMBAK',
    'kode_cabang' => 'BTN',
  ),
  385 => 
  array (
    'kode_wilayah' => 'WBTN000022',
    'nama_wilayah' => 'MANDALAWANGI',
    'kode_cabang' => 'BTN',
  ),
  386 => 
  array (
    'kode_wilayah' => 'WBTN000023',
    'nama_wilayah' => 'PANDEGLANG',
    'kode_cabang' => 'BTN',
  ),
  387 => 
  array (
    'kode_wilayah' => 'WBTN000024',
    'nama_wilayah' => 'CILEGON 1',
    'kode_cabang' => 'BTN',
  ),
  388 => 
  array (
    'kode_wilayah' => 'WBTN000025',
    'nama_wilayah' => 'PASAR CIKUPA',
    'kode_cabang' => 'BTN',
  ),
  389 => 
  array (
    'kode_wilayah' => 'WBTN000026',
    'nama_wilayah' => 'MENES',
    'kode_cabang' => 'BTN',
  ),
  390 => 
  array (
    'kode_wilayah' => 'WBTN000027',
    'nama_wilayah' => 'PASAR SEPATAN',
    'kode_cabang' => 'BTN',
  ),
  391 => 
  array (
    'kode_wilayah' => 'WBTN000028',
    'nama_wilayah' => 'PASAR CIRACAS',
    'kode_cabang' => 'BTN',
  ),
  392 => 
  array (
    'kode_wilayah' => 'WBTN000029',
    'nama_wilayah' => 'SERANG',
    'kode_cabang' => 'BTN',
  ),
  393 => 
  array (
    'kode_wilayah' => 'WBTN000030',
    'nama_wilayah' => 'LABUAN',
    'kode_cabang' => 'BTN',
  ),
  394 => 
  array (
    'kode_wilayah' => 'WBTN000031',
    'nama_wilayah' => 'PASAR TENJO',
    'kode_cabang' => 'BTN',
  ),
  395 => 
  array (
    'kode_wilayah' => 'WBTN000032',
    'nama_wilayah' => 'PASAR CURUG',
    'kode_cabang' => 'BTN',
  ),
  396 => 
  array (
    'kode_wilayah' => 'WBTN000033',
    'nama_wilayah' => 'DARU',
    'kode_cabang' => 'BTN',
  ),
  397 => 
  array (
    'kode_wilayah' => 'WBTN000034',
    'nama_wilayah' => 'KRAGILAN',
    'kode_cabang' => 'BTN',
  ),
  398 => 
  array (
    'kode_wilayah' => 'WBTN000035',
    'nama_wilayah' => 'KLAPADUA',
    'kode_cabang' => 'BTN',
  ),
  399 => 
  array (
    'kode_wilayah' => 'WBTN000036',
    'nama_wilayah' => 'PANIMBANG',
    'kode_cabang' => 'BTN',
  ),
  400 => 
  array (
    'kode_wilayah' => 'WBTN000037',
    'nama_wilayah' => 'PASAR KELAPA',
    'kode_cabang' => 'BTN',
  ),
  401 => 
  array (
    'kode_wilayah' => 'WBTN000038',
    'nama_wilayah' => 'PAGEBANGAN',
    'kode_cabang' => 'BTN',
  ),
  402 => 
  array (
    'kode_wilayah' => 'WBTN000039',
    'nama_wilayah' => 'ANYAR',
    'kode_cabang' => 'BTN',
  ),
  403 => 
  array (
    'kode_wilayah' => 'WBTN000040',
    'nama_wilayah' => 'MALINGPING',
    'kode_cabang' => 'BTN',
  ),
  404 => 
  array (
    'kode_wilayah' => 'WBTN000041',
    'nama_wilayah' => 'PASAR SABONG',
    'kode_cabang' => 'BTN',
  ),
  405 => 
  array (
    'kode_wilayah' => 'WBTN000042',
    'nama_wilayah' => 'PICUNG',
    'kode_cabang' => 'BTN',
  ),
  406 => 
  array (
    'kode_wilayah' => 'WBTN000043',
    'nama_wilayah' => 'BANTEN LAMA',
    'kode_cabang' => 'BTN',
  ),
  407 => 
  array (
    'kode_wilayah' => 'WBTN000044',
    'nama_wilayah' => 'PONTANG',
    'kode_cabang' => 'BTN',
  ),
  408 => 
  array (
    'kode_wilayah' => 'WBTN000045',
    'nama_wilayah' => 'SERANG KOTA',
    'kode_cabang' => 'BTN',
  ),
  409 => 
  array (
    'kode_wilayah' => 'WBTN000046',
    'nama_wilayah' => 'KRAMATWATU',
    'kode_cabang' => 'BTN',
  ),
  410 => 
  array (
    'kode_wilayah' => 'WBTN000047',
    'nama_wilayah' => 'BAYAH',
    'kode_cabang' => 'BTN',
  ),
  411 => 
  array (
    'kode_wilayah' => 'WBTN000048',
    'nama_wilayah' => 'CIBALIUNG',
    'kode_cabang' => 'BTN',
  ),
  412 => 
  array (
    'kode_wilayah' => 'WBTN000049',
    'nama_wilayah' => 'SUMUR',
    'kode_cabang' => 'BTN',
  ),
  413 => 
  array (
    'kode_wilayah' => 'WBTN000050',
    'nama_wilayah' => 'MAJASARI',
    'kode_cabang' => 'BTN',
  ),
  414 => 
  array (
    'kode_wilayah' => 'WBTN000051',
    'nama_wilayah' => 'CADASARI',
    'kode_cabang' => 'BTN',
  ),
  415 => 
  array (
    'kode_wilayah' => 'WBTN000052',
    'nama_wilayah' => 'CILEGON 2',
    'kode_cabang' => 'BTN',
  ),
  416 => 
  array (
    'kode_wilayah' => 'WBTN000053',
    'nama_wilayah' => 'GAJRUG',
    'kode_cabang' => 'BTN',
  ),
  417 => 
  array (
    'kode_wilayah' => 'WBTN000054',
    'nama_wilayah' => 'TAKTAKAN',
    'kode_cabang' => 'BTN',
  ),
  418 => 
  array (
    'kode_wilayah' => 'WBTN000055',
    'nama_wilayah' => 'PADARINCANG',
    'kode_cabang' => 'BTN',
  ),
  419 => 
  array (
    'kode_wilayah' => 'WBTN000059',
    'nama_wilayah' => 'CIPOCOK JAYA',
    'kode_cabang' => 'BTN',
  ),
  420 => 
  array (
    'kode_wilayah' => 'WBTN000061',
    'nama_wilayah' => 'KAB. PANDEGLANG',
    'kode_cabang' => 'BTN',
  ),
  421 => 
  array (
    'kode_wilayah' => 'WBTN000062',
    'nama_wilayah' => 'KAB. LEBAK',
    'kode_cabang' => 'BTN',
  ),
  422 => 
  array (
    'kode_wilayah' => 'WBTN000063',
    'nama_wilayah' => 'CILEGON',
    'kode_cabang' => 'BTN',
  ),
  423 => 
  array (
    'kode_wilayah' => 'WBTN000064',
    'nama_wilayah' => 'KOTA. SERANG',
    'kode_cabang' => 'BTN',
  ),
  424 => 
  array (
    'kode_wilayah' => 'WBTN000065',
    'nama_wilayah' => 'KAB. TANGERANG',
    'kode_cabang' => 'BTN',
  ),
  425 => 
  array (
    'kode_wilayah' => 'WBTN000066',
    'nama_wilayah' => 'KAB. SERANG',
    'kode_cabang' => 'BTN',
  ),
  426 => 
  array (
    'kode_wilayah' => 'WCRB000001',
    'nama_wilayah' => 'ANCARAN',
    'kode_cabang' => 'CRB',
  ),
  427 => 
  array (
    'kode_wilayah' => 'WCRB000002',
    'nama_wilayah' => 'LURAGUNG',
    'kode_cabang' => 'CRB',
  ),
  428 => 
  array (
    'kode_wilayah' => 'WCRB000003',
    'nama_wilayah' => 'PASAR KUNINGAN KOTA',
    'kode_cabang' => 'CRB',
  ),
  429 => 
  array (
    'kode_wilayah' => 'WCRB000004',
    'nama_wilayah' => 'CIKIJING',
    'kode_cabang' => 'CRB',
  ),
  430 => 
  array (
    'kode_wilayah' => 'WCRB000005',
    'nama_wilayah' => 'CILIMUS',
    'kode_cabang' => 'CRB',
  ),
  431 => 
  array (
    'kode_wilayah' => 'WCRB000006',
    'nama_wilayah' => 'PASAR PERUMNAS',
    'kode_cabang' => 'CRB',
  ),
  432 => 
  array (
    'kode_wilayah' => 'WCRB000007',
    'nama_wilayah' => 'DRAJAT',
    'kode_cabang' => 'CRB',
  ),
  433 => 
  array (
    'kode_wilayah' => 'WCRB000008',
    'nama_wilayah' => 'KRAMAT',
    'kode_cabang' => 'CRB',
  ),
  434 => 
  array (
    'kode_wilayah' => 'WCRB000009',
    'nama_wilayah' => 'JAGASATRU',
    'kode_cabang' => 'CRB',
  ),
  435 => 
  array (
    'kode_wilayah' => 'WCRB000010',
    'nama_wilayah' => 'KANOMAN',
    'kode_cabang' => 'CRB',
  ),
  436 => 
  array (
    'kode_wilayah' => 'WCRB000011',
    'nama_wilayah' => 'VILLA INTAN',
    'kode_cabang' => 'CRB',
  ),
  437 => 
  array (
    'kode_wilayah' => 'WCRB000012',
    'nama_wilayah' => 'KALITANJUNG',
    'kode_cabang' => 'CRB',
  ),
  438 => 
  array (
    'kode_wilayah' => 'WCRB000013',
    'nama_wilayah' => 'SUMBER',
    'kode_cabang' => 'CRB',
  ),
  439 => 
  array (
    'kode_wilayah' => 'WCRB000014',
    'nama_wilayah' => 'PLERED',
    'kode_cabang' => 'CRB',
  ),
  440 => 
  array (
    'kode_wilayah' => 'WCRB000015',
    'nama_wilayah' => 'ARGASUNYA',
    'kode_cabang' => 'CRB',
  ),
  441 => 
  array (
    'kode_wilayah' => 'WCRB000016',
    'nama_wilayah' => 'PERUMNAS BURUNG',
    'kode_cabang' => 'CRB',
  ),
  442 => 
  array (
    'kode_wilayah' => 'WCRB000017',
    'nama_wilayah' => 'PERUMNAS GUNUNG',
    'kode_cabang' => 'CRB',
  ),
  443 => 
  array (
    'kode_wilayah' => 'WCRB000018',
    'nama_wilayah' => 'LEUWIMUNDING',
    'kode_cabang' => 'CRB',
  ),
  444 => 
  array (
    'kode_wilayah' => 'WCRB000019',
    'nama_wilayah' => 'CIPERNA',
    'kode_cabang' => 'CRB',
  ),
  445 => 
  array (
    'kode_wilayah' => 'WCRB000020',
    'nama_wilayah' => 'KEBONPELOK',
    'kode_cabang' => 'CRB',
  ),
  446 => 
  array (
    'kode_wilayah' => 'WCRB000021',
    'nama_wilayah' => 'BEBER',
    'kode_cabang' => 'CRB',
  ),
  447 => 
  array (
    'kode_wilayah' => 'WCRB000022',
    'nama_wilayah' => 'CARACAS',
    'kode_cabang' => 'CRB',
  ),
  448 => 
  array (
    'kode_wilayah' => 'WCRB000023',
    'nama_wilayah' => 'MANDIRANCAN',
    'kode_cabang' => 'CRB',
  ),
  449 => 
  array (
    'kode_wilayah' => 'WCRB000024',
    'nama_wilayah' => 'PANCALANG',
    'kode_cabang' => 'CRB',
  ),
  450 => 
  array (
    'kode_wilayah' => 'WCRB000025',
    'nama_wilayah' => 'SINDANGKEMPENG',
    'kode_cabang' => 'CRB',
  ),
  451 => 
  array (
    'kode_wilayah' => 'WCRB000026',
    'nama_wilayah' => 'KANGGRAKSAN',
    'kode_cabang' => 'CRB',
  ),
  452 => 
  array (
    'kode_wilayah' => 'WCRB000027',
    'nama_wilayah' => 'KARANGGETAS',
    'kode_cabang' => 'CRB',
  ),
  453 => 
  array (
    'kode_wilayah' => 'WCRB000028',
    'nama_wilayah' => 'WERU',
    'kode_cabang' => 'CRB',
  ),
  454 => 
  array (
    'kode_wilayah' => 'WCRB000029',
    'nama_wilayah' => 'RAJAGALUH',
    'kode_cabang' => 'CRB',
  ),
  455 => 
  array (
    'kode_wilayah' => 'WCRB000030',
    'nama_wilayah' => 'PANJALIN',
    'kode_cabang' => 'CRB',
  ),
  456 => 
  array (
    'kode_wilayah' => 'WCRB000031',
    'nama_wilayah' => 'PRAPATAN',
    'kode_cabang' => 'CRB',
  ),
  457 => 
  array (
    'kode_wilayah' => 'WCRB000032',
    'nama_wilayah' => 'JATIWANGI',
    'kode_cabang' => 'CRB',
  ),
  458 => 
  array (
    'kode_wilayah' => 'WCRB000033',
    'nama_wilayah' => 'KADIPATEN',
    'kode_cabang' => 'CRB',
  ),
  459 => 
  array (
    'kode_wilayah' => 'WCRB000034',
    'nama_wilayah' => 'CIGASONG',
    'kode_cabang' => 'CRB',
  ),
  460 => 
  array (
    'kode_wilayah' => 'WCRB000035',
    'nama_wilayah' => 'MAJA',
    'kode_cabang' => 'CRB',
  ),
  461 => 
  array (
    'kode_wilayah' => 'WCRB000036',
    'nama_wilayah' => 'TALAGA',
    'kode_cabang' => 'CRB',
  ),
  462 => 
  array (
    'kode_wilayah' => 'WCRB000037',
    'nama_wilayah' => 'LOSARI',
    'kode_cabang' => 'CRB',
  ),
  463 => 
  array (
    'kode_wilayah' => 'WCRB000038',
    'nama_wilayah' => 'GEBANG',
    'kode_cabang' => 'CRB',
  ),
  464 => 
  array (
    'kode_wilayah' => 'WCRB000039',
    'nama_wilayah' => 'CILEDUG',
    'kode_cabang' => 'CRB',
  ),
  465 => 
  array (
    'kode_wilayah' => 'WCRB000040',
    'nama_wilayah' => 'BABAKAN',
    'kode_cabang' => 'CRB',
  ),
  466 => 
  array (
    'kode_wilayah' => 'WCRB000041',
    'nama_wilayah' => 'PABUARAN',
    'kode_cabang' => 'CRB',
  ),
  467 => 
  array (
    'kode_wilayah' => 'WCRB000042',
    'nama_wilayah' => 'SINDANGLAUT',
    'kode_cabang' => 'CRB',
  ),
  468 => 
  array (
    'kode_wilayah' => 'WCRB000043',
    'nama_wilayah' => 'SEDONG',
    'kode_cabang' => 'CRB',
  ),
  469 => 
  array (
    'kode_wilayah' => 'WCRB000044',
    'nama_wilayah' => 'LEMAHABANG',
    'kode_cabang' => 'CRB',
  ),
  470 => 
  array (
    'kode_wilayah' => 'WCRB000045',
    'nama_wilayah' => 'TALUN',
    'kode_cabang' => 'CRB',
  ),
  471 => 
  array (
    'kode_wilayah' => 'WCRB000046',
    'nama_wilayah' => 'MEGU',
    'kode_cabang' => 'CRB',
  ),
  472 => 
  array (
    'kode_wilayah' => 'WCRB000047',
    'nama_wilayah' => 'PLUMBON',
    'kode_cabang' => 'CRB',
  ),
  473 => 
  array (
    'kode_wilayah' => 'WCRB000048',
    'nama_wilayah' => 'JAMBLANG',
    'kode_cabang' => 'CRB',
  ),
  474 => 
  array (
    'kode_wilayah' => 'WCRB000049',
    'nama_wilayah' => 'GEMPOL',
    'kode_cabang' => 'CRB',
  ),
  475 => 
  array (
    'kode_wilayah' => 'WCRB000050',
    'nama_wilayah' => 'PALIMANAN',
    'kode_cabang' => 'CRB',
  ),
  476 => 
  array (
    'kode_wilayah' => 'WCRB000051',
    'nama_wilayah' => 'TRUSMI',
    'kode_cabang' => 'CRB',
  ),
  477 => 
  array (
    'kode_wilayah' => 'WCRB000052',
    'nama_wilayah' => 'ARJAWINANGUN',
    'kode_cabang' => 'CRB',
  ),
  478 => 
  array (
    'kode_wilayah' => 'WCRB000053',
    'nama_wilayah' => 'JATIBARANG',
    'kode_cabang' => 'CRB',
  ),
  479 => 
  array (
    'kode_wilayah' => 'WCRB000054',
    'nama_wilayah' => 'KARANGAMPEL',
    'kode_cabang' => 'CRB',
  ),
  480 => 
  array (
    'kode_wilayah' => 'WCRB000055',
    'nama_wilayah' => 'BALONGAN',
    'kode_cabang' => 'CRB',
  ),
  481 => 
  array (
    'kode_wilayah' => 'WCRB000056',
    'nama_wilayah' => 'KAPETAKAN',
    'kode_cabang' => 'CRB',
  ),
  482 => 
  array (
    'kode_wilayah' => 'WCRB000057',
    'nama_wilayah' => 'KLAYAN',
    'kode_cabang' => 'CRB',
  ),
  483 => 
  array (
    'kode_wilayah' => 'WCRB000058',
    'nama_wilayah' => 'BEDULAN',
    'kode_cabang' => 'CRB',
  ),
  484 => 
  array (
    'kode_wilayah' => 'WCRB000059',
    'nama_wilayah' => 'GEGESIK',
    'kode_cabang' => 'CRB',
  ),
  485 => 
  array (
    'kode_wilayah' => 'WCRB000060',
    'nama_wilayah' => 'CELANCANG',
    'kode_cabang' => 'CRB',
  ),
  486 => 
  array (
    'kode_wilayah' => 'WCRB000061',
    'nama_wilayah' => 'MUNDU',
    'kode_cabang' => 'CRB',
  ),
  487 => 
  array (
    'kode_wilayah' => 'WCRB000062',
    'nama_wilayah' => 'PLANGON',
    'kode_cabang' => 'CRB',
  ),
  488 => 
  array (
    'kode_wilayah' => 'WCRB000063',
    'nama_wilayah' => 'JUMBLENG',
    'kode_cabang' => 'CRB',
  ),
  489 => 
  array (
    'kode_wilayah' => 'WCRB000064',
    'nama_wilayah' => 'CAPLEK',
    'kode_cabang' => 'CRB',
  ),
  490 => 
  array (
    'kode_wilayah' => 'WCRB000065',
    'nama_wilayah' => 'PULASAREN',
    'kode_cabang' => 'CRB',
  ),
  491 => 
  array (
    'kode_wilayah' => 'WCRB000066',
    'nama_wilayah' => 'PETRATEAN',
    'kode_cabang' => 'CRB',
  ),
  492 => 
  array (
    'kode_wilayah' => 'WCRB000067',
    'nama_wilayah' => 'PEKIRINGAN',
    'kode_cabang' => 'CRB',
  ),
  493 => 
  array (
    'kode_wilayah' => 'WCRB000068',
    'nama_wilayah' => 'PEKALIPAN',
    'kode_cabang' => 'CRB',
  ),
  494 => 
  array (
    'kode_wilayah' => 'WCRB000069',
    'nama_wilayah' => 'SUNYARAGI',
    'kode_cabang' => 'CRB',
  ),
  495 => 
  array (
    'kode_wilayah' => 'WCRB000070',
    'nama_wilayah' => 'CIDENG',
    'kode_cabang' => 'CRB',
  ),
  496 => 
  array (
    'kode_wilayah' => 'WCRB000071',
    'nama_wilayah' => 'KESENDEN',
    'kode_cabang' => 'CRB',
  ),
  497 => 
  array (
    'kode_wilayah' => 'WCRB000072',
    'nama_wilayah' => 'DUKUPUNTANG',
    'kode_cabang' => 'CRB',
  ),
  498 => 
  array (
    'kode_wilayah' => 'WCRB000073',
    'nama_wilayah' => 'TEGAL',
    'kode_cabang' => 'CRB',
  ),
  499 => 
  array (
    'kode_wilayah' => 'WCRB000074',
    'nama_wilayah' => 'PEMALANG',
    'kode_cabang' => 'CRB',
  ),
  500 => 
  array (
    'kode_wilayah' => 'WCRB000075',
    'nama_wilayah' => 'BREBES',
    'kode_cabang' => 'CRB',
  ),
  501 => 
  array (
    'kode_wilayah' => 'WCRB000076',
    'nama_wilayah' => 'KADUGEDE',
    'kode_cabang' => 'CRB',
  ),
  502 => 
  array (
    'kode_wilayah' => 'WCRB000077',
    'nama_wilayah' => 'DARMA',
    'kode_cabang' => 'CRB',
  ),
  503 => 
  array (
    'kode_wilayah' => 'WCRB000078',
    'nama_wilayah' => 'MALEBER',
    'kode_cabang' => 'CRB',
  ),
  504 => 
  array (
    'kode_wilayah' => 'WCRB000079',
    'nama_wilayah' => 'JALAKSANA',
    'kode_cabang' => 'CRB',
  ),
  505 => 
  array (
    'kode_wilayah' => 'WCRB000080',
    'nama_wilayah' => 'CIWARINGIN',
    'kode_cabang' => 'CRB',
  ),
  506 => 
  array (
    'kode_wilayah' => 'WCRB000081',
    'nama_wilayah' => 'PALASAH',
    'kode_cabang' => 'CRB',
  ),
  507 => 
  array (
    'kode_wilayah' => 'WCRB000082',
    'nama_wilayah' => 'KARANGJALAK',
    'kode_cabang' => 'CRB',
  ),
  508 => 
  array (
    'kode_wilayah' => 'WCRB000083',
    'nama_wilayah' => 'CIAWIGEBANG',
    'kode_cabang' => 'CRB',
  ),
  509 => 
  array (
    'kode_wilayah' => 'WCRB000084',
    'nama_wilayah' => 'WALED',
    'kode_cabang' => 'CRB',
  ),
  510 => 
  array (
    'kode_wilayah' => 'WCRB000085',
    'nama_wilayah' => 'INDRAMAYU',
    'kode_cabang' => 'CRB',
  ),
  511 => 
  array (
    'kode_wilayah' => 'WCRB000086',
    'nama_wilayah' => 'KESAMBI',
    'kode_cabang' => 'CRB',
  ),
  512 => 
  array (
    'kode_wilayah' => 'WCRB000087',
    'nama_wilayah' => 'MAJASEM',
    'kode_cabang' => 'CRB',
  ),
  513 => 
  array (
    'kode_wilayah' => 'WCRB000088',
    'nama_wilayah' => 'LIGUNG',
    'kode_cabang' => 'CRB',
  ),
  514 => 
  array (
    'kode_wilayah' => 'WCRB000089',
    'nama_wilayah' => 'CIMALAKA',
    'kode_cabang' => 'CRB',
  ),
  515 => 
  array (
    'kode_wilayah' => 'WCRB000090',
    'nama_wilayah' => 'HAURGEULIS',
    'kode_cabang' => 'CRB',
  ),
  516 => 
  array (
    'kode_wilayah' => 'WCRB000091',
    'nama_wilayah' => 'CIBOLERANG',
    'kode_cabang' => 'CRB',
  ),
  517 => 
  array (
    'kode_wilayah' => 'WCRB000092',
    'nama_wilayah' => 'JATITUJUH',
    'kode_cabang' => 'CRB',
  ),
  518 => 
  array (
    'kode_wilayah' => 'WCRB000093',
    'nama_wilayah' => 'PATROL',
    'kode_cabang' => 'CRB',
  ),
  519 => 
  array (
    'kode_wilayah' => 'WCRB000094',
    'nama_wilayah' => 'KEDAWUNG',
    'kode_cabang' => 'CRB',
  ),
  520 => 
  array (
    'kode_wilayah' => 'WCRB000095',
    'nama_wilayah' => 'PUSAKANAGARA',
    'kode_cabang' => 'CRB',
  ),
  521 => 
  array (
    'kode_wilayah' => 'WCRB000096',
    'nama_wilayah' => 'SUBANG',
    'kode_cabang' => 'CRB',
  ),
  522 => 
  array (
    'kode_wilayah' => 'WCRB000098',
    'nama_wilayah' => 'CIASEM',
    'kode_cabang' => 'CRB',
  ),
  523 => 
  array (
    'kode_wilayah' => 'WGRT000001',
    'nama_wilayah' => 'SUKAWENING',
    'kode_cabang' => 'GRT',
  ),
  524 => 
  array (
    'kode_wilayah' => 'WGRT000002',
    'nama_wilayah' => 'LEWO',
    'kode_cabang' => 'GRT',
  ),
  525 => 
  array (
    'kode_wilayah' => 'WGRT000003',
    'nama_wilayah' => 'PAMEUNGPEUK',
    'kode_cabang' => 'GRT',
  ),
  526 => 
  array (
    'kode_wilayah' => 'WGRT000004',
    'nama_wilayah' => 'GARUT KOTA',
    'kode_cabang' => 'GRT',
  ),
  527 => 
  array (
    'kode_wilayah' => 'WGRT000005',
    'nama_wilayah' => 'CICALENGKA',
    'kode_cabang' => 'GRT',
  ),
  528 => 
  array (
    'kode_wilayah' => 'WGRT000006',
    'nama_wilayah' => 'MALANGBONG',
    'kode_cabang' => 'GRT',
  ),
  529 => 
  array (
    'kode_wilayah' => 'WGRT000007',
    'nama_wilayah' => 'BANDREK',
    'kode_cabang' => 'GRT',
  ),
  530 => 
  array (
    'kode_wilayah' => 'WGRT000008',
    'nama_wilayah' => 'CIPARAY',
    'kode_cabang' => 'GRT',
  ),
  531 => 
  array (
    'kode_wilayah' => 'WGRT000009',
    'nama_wilayah' => 'SINGAJAYA',
    'kode_cabang' => 'GRT',
  ),
  532 => 
  array (
    'kode_wilayah' => 'WGRT000010',
    'nama_wilayah' => 'CIKAJANG',
    'kode_cabang' => 'GRT',
  ),
  533 => 
  array (
    'kode_wilayah' => 'WGRT000011',
    'nama_wilayah' => 'ANDIR',
    'kode_cabang' => 'GRT',
  ),
  534 => 
  array (
    'kode_wilayah' => 'WGRT000012',
    'nama_wilayah' => 'LELES',
    'kode_cabang' => 'GRT',
  ),
  535 => 
  array (
    'kode_wilayah' => 'WGRT000013',
    'nama_wilayah' => 'LIMBANGAN',
    'kode_cabang' => 'GRT',
  ),
  536 => 
  array (
    'kode_wilayah' => 'WGRT000014',
    'nama_wilayah' => 'CIAWITALI',
    'kode_cabang' => 'GRT',
  ),
  537 => 
  array (
    'kode_wilayah' => 'WGRT000015',
    'nama_wilayah' => 'CIHUNI',
    'kode_cabang' => 'GRT',
  ),
  538 => 
  array (
    'kode_wilayah' => 'WGRT000016',
    'nama_wilayah' => 'SAMARANG',
    'kode_cabang' => 'GRT',
  ),
  539 => 
  array (
    'kode_wilayah' => 'WGRT000017',
    'nama_wilayah' => 'WANARAJA',
    'kode_cabang' => 'GRT',
  ),
  540 => 
  array (
    'kode_wilayah' => 'WGRT000018',
    'nama_wilayah' => 'KADUNGORA',
    'kode_cabang' => 'GRT',
  ),
  541 => 
  array (
    'kode_wilayah' => 'WGRT000019',
    'nama_wilayah' => 'TOBLONG',
    'kode_cabang' => 'GRT',
  ),
  542 => 
  array (
    'kode_wilayah' => 'WGRT000020',
    'nama_wilayah' => 'KAMOJANG',
    'kode_cabang' => 'GRT',
  ),
  543 => 
  array (
    'kode_wilayah' => 'WGRT000021',
    'nama_wilayah' => 'GUNTUR',
    'kode_cabang' => 'GRT',
  ),
  544 => 
  array (
    'kode_wilayah' => 'WGRT000022',
    'nama_wilayah' => 'CIMURAH',
    'kode_cabang' => 'GRT',
  ),
  545 => 
  array (
    'kode_wilayah' => 'WGRT000023',
    'nama_wilayah' => 'GENTENG',
    'kode_cabang' => 'GRT',
  ),
  546 => 
  array (
    'kode_wilayah' => 'WGRT000024',
    'nama_wilayah' => 'BANYURESMI',
    'kode_cabang' => 'GRT',
  ),
  547 => 
  array (
    'kode_wilayah' => 'WGRT000025',
    'nama_wilayah' => 'TAROGONG',
    'kode_cabang' => 'GRT',
  ),
  548 => 
  array (
    'kode_wilayah' => 'WGRT000026',
    'nama_wilayah' => 'CIBODAS',
    'kode_cabang' => 'GRT',
  ),
  549 => 
  array (
    'kode_wilayah' => 'WGRT000027',
    'nama_wilayah' => 'PASIRWANGI',
    'kode_cabang' => 'GRT',
  ),
  550 => 
  array (
    'kode_wilayah' => 'WGRT000028',
    'nama_wilayah' => 'BAYONGBONG',
    'kode_cabang' => 'GRT',
  ),
  551 => 
  array (
    'kode_wilayah' => 'WGRT000029',
    'nama_wilayah' => 'KARANGPAWITAN',
    'kode_cabang' => 'GRT',
  ),
  552 => 
  array (
    'kode_wilayah' => 'WGRT000030',
    'nama_wilayah' => 'CISURUPAN',
    'kode_cabang' => 'GRT',
  ),
  553 => 
  array (
    'kode_wilayah' => 'WGRT000031',
    'nama_wilayah' => 'LEUWIGOONG',
    'kode_cabang' => 'GRT',
  ),
  554 => 
  array (
    'kode_wilayah' => 'WGRT000032',
    'nama_wilayah' => 'CIGEDUG',
    'kode_cabang' => 'GRT',
  ),
  555 => 
  array (
    'kode_wilayah' => 'WGRT000033',
    'nama_wilayah' => 'CILIMUS',
    'kode_cabang' => 'GRT',
  ),
  556 => 
  array (
    'kode_wilayah' => 'WGRT000034',
    'nama_wilayah' => 'CILAWU',
    'kode_cabang' => 'GRT',
  ),
  557 => 
  array (
    'kode_wilayah' => 'WGRT000035',
    'nama_wilayah' => 'WADO',
    'kode_cabang' => 'GRT',
  ),
  558 => 
  array (
    'kode_wilayah' => 'WGRT000036',
    'nama_wilayah' => 'CIPEUNDEUY',
    'kode_cabang' => 'GRT',
  ),
  559 => 
  array (
    'kode_wilayah' => 'WGRT000037',
    'nama_wilayah' => 'CISOMPET',
    'kode_cabang' => 'GRT',
  ),
  560 => 
  array (
    'kode_wilayah' => 'WGRT000038',
    'nama_wilayah' => 'CIBATU',
    'kode_cabang' => 'GRT',
  ),
  561 => 
  array (
    'kode_wilayah' => 'WGRT000039',
    'nama_wilayah' => 'RANCABANGO',
    'kode_cabang' => 'GRT',
  ),
  562 => 
  array (
    'kode_wilayah' => 'WGRT000040',
    'nama_wilayah' => 'SUKARESMI',
    'kode_cabang' => 'GRT',
  ),
  563 => 
  array (
    'kode_wilayah' => 'WGRT000041',
    'nama_wilayah' => 'SALAWU',
    'kode_cabang' => 'GRT',
  ),
  564 => 
  array (
    'kode_wilayah' => 'WGRT000042',
    'nama_wilayah' => 'SUKADANA',
    'kode_cabang' => 'GRT',
  ),
  565 => 
  array (
    'kode_wilayah' => 'WGRT000043',
    'nama_wilayah' => 'NAGREG',
    'kode_cabang' => 'GRT',
  ),
  566 => 
  array (
    'kode_wilayah' => 'WGRT000044',
    'nama_wilayah' => 'BOJONGLOA CILAWU',
    'kode_cabang' => 'GRT',
  ),
  567 => 
  array (
    'kode_wilayah' => 'WGRT000045',
    'nama_wilayah' => 'CIBUGEL',
    'kode_cabang' => 'GRT',
  ),
  568 => 
  array (
    'kode_wilayah' => 'WGRT000046',
    'nama_wilayah' => 'DARMARAJA',
    'kode_cabang' => 'GRT',
  ),
  569 => 
  array (
    'kode_wilayah' => 'WGRT000047',
    'nama_wilayah' => 'BANJARWANGI',
    'kode_cabang' => 'GRT',
  ),
  570 => 
  array (
    'kode_wilayah' => 'WGRT000048',
    'nama_wilayah' => 'BUNGBULANG',
    'kode_cabang' => 'GRT',
  ),
  571 => 
  array (
    'kode_wilayah' => 'WGRT000049',
    'nama_wilayah' => 'CIBALONG',
    'kode_cabang' => 'GRT',
  ),
  572 => 
  array (
    'kode_wilayah' => 'WGRT000050',
    'nama_wilayah' => 'CARINGIN',
    'kode_cabang' => 'GRT',
  ),
  573 => 
  array (
    'kode_wilayah' => 'WGRT000051',
    'nama_wilayah' => 'SITURAJA',
    'kode_cabang' => 'GRT',
  ),
  574 => 
  array (
    'kode_wilayah' => 'WGRT000052',
    'nama_wilayah' => 'CIBIUK',
    'kode_cabang' => 'GRT',
  ),
  575 => 
  array (
    'kode_wilayah' => 'WGRT000053',
    'nama_wilayah' => 'Bantarujeg',
    'kode_cabang' => 'GRT',
  ),
  576 => 
  array (
    'kode_wilayah' => 'WKLT000001',
    'nama_wilayah' => 'KULON PROGO, PASAR WATES',
    'kode_cabang' => 'KLT',
  ),
  577 => 
  array (
    'kode_wilayah' => 'WKLT000002',
    'nama_wilayah' => 'GUNUNG KIDUL, PONJONG',
    'kode_cabang' => 'KLT',
  ),
  578 => 
  array (
    'kode_wilayah' => 'WKLT000003',
    'nama_wilayah' => 'BOYOLALI, SIMO',
    'kode_cabang' => 'KLT',
  ),
  579 => 
  array (
    'kode_wilayah' => 'WKLT000004',
    'nama_wilayah' => 'SUKOHARJO, BEKONANG',
    'kode_cabang' => 'KLT',
  ),
  580 => 
  array (
    'kode_wilayah' => 'WKLT000005',
    'nama_wilayah' => 'KLATEN, PONGGOK',
    'kode_cabang' => 'KLT',
  ),
  581 => 
  array (
    'kode_wilayah' => 'WKLT000006',
    'nama_wilayah' => 'MAGELANG, MUNTILAN',
    'kode_cabang' => 'KLT',
  ),
  582 => 
  array (
    'kode_wilayah' => 'WKLT000007',
    'nama_wilayah' => 'KLATEN, KARANGANOM',
    'kode_cabang' => 'KLT',
  ),
  583 => 
  array (
    'kode_wilayah' => 'WKLT000008',
    'nama_wilayah' => 'GUNUNG KIDUL,, PASAR SEMIN',
    'kode_cabang' => 'KLT',
  ),
  584 => 
  array (
    'kode_wilayah' => 'WKLT000009',
    'nama_wilayah' => 'GUNUNG KIDUL, WONOSARI',
    'kode_cabang' => 'KLT',
  ),
  585 => 
  array (
    'kode_wilayah' => 'WKLT000010',
    'nama_wilayah' => 'KLATEN, PASAR CAWAS',
    'kode_cabang' => 'KLT',
  ),
  586 => 
  array (
    'kode_wilayah' => 'WKLT000011',
    'nama_wilayah' => 'YOGYAKARTA, PASAR GIWANGAN',
    'kode_cabang' => 'KLT',
  ),
  587 => 
  array (
    'kode_wilayah' => 'WKLT000012',
    'nama_wilayah' => 'SLEMAN, PASAR SLEMAN',
    'kode_cabang' => 'KLT',
  ),
  588 => 
  array (
    'kode_wilayah' => 'WKLT000013',
    'nama_wilayah' => 'KLATEN, PEDAN',
    'kode_cabang' => 'KLT',
  ),
  589 => 
  array (
    'kode_wilayah' => 'WKLT000014',
    'nama_wilayah' => 'YOGYAKARTA, GONDOKUSUMAN',
    'kode_cabang' => 'KLT',
  ),
  590 => 
  array (
    'kode_wilayah' => 'WKLT000015',
    'nama_wilayah' => 'BANTUL, SEWON',
    'kode_cabang' => 'KLT',
  ),
  591 => 
  array (
    'kode_wilayah' => 'WKLT000016',
    'nama_wilayah' => 'KARANGANANYAR, TASIKMADU',
    'kode_cabang' => 'KLT',
  ),
  592 => 
  array (
    'kode_wilayah' => 'WKLT000017',
    'nama_wilayah' => 'KARANGANYAR, KARANGANYAR',
    'kode_cabang' => 'KLT',
  ),
  593 => 
  array (
    'kode_wilayah' => 'WKLT000018',
    'nama_wilayah' => 'SUKOHARJO, POLOKARTO',
    'kode_cabang' => 'KLT',
  ),
  594 => 
  array (
    'kode_wilayah' => 'WKLT000019',
    'nama_wilayah' => 'BOYOLALI, PASAR SUNGGINGAN',
    'kode_cabang' => 'KLT',
  ),
  595 => 
  array (
    'kode_wilayah' => 'WKLT000020',
    'nama_wilayah' => 'KLATEN, PASAR SRAGO',
    'kode_cabang' => 'KLT',
  ),
  596 => 
  array (
    'kode_wilayah' => 'WKLT000021',
    'nama_wilayah' => 'SURAKARTA, PASAR LEGI',
    'kode_cabang' => 'KLT',
  ),
  597 => 
  array (
    'kode_wilayah' => 'WKLT000022',
    'nama_wilayah' => 'KLATEN, NGAWEN',
    'kode_cabang' => 'KLT',
  ),
  598 => 
  array (
    'kode_wilayah' => 'WKLT000023',
    'nama_wilayah' => 'SLEMAN, PASAR KOLOMBO',
    'kode_cabang' => 'KLT',
  ),
  599 => 
  array (
    'kode_wilayah' => 'WKLT000024',
    'nama_wilayah' => 'KLATEN, GANTIWARNO',
    'kode_cabang' => 'KLT',
  ),
  600 => 
  array (
    'kode_wilayah' => 'WKLT000025',
    'nama_wilayah' => 'SLEMAN, GAMPING',
    'kode_cabang' => 'KLT',
  ),
  601 => 
  array (
    'kode_wilayah' => 'WKLT000026',
    'nama_wilayah' => 'BANTUL PLERED',
    'kode_cabang' => 'KLT',
  ),
  602 => 
  array (
    'kode_wilayah' => 'WKLT000027',
    'nama_wilayah' => 'KLATEN, KEMALANG',
    'kode_cabang' => 'KLT',
  ),
  603 => 
  array (
    'kode_wilayah' => 'WKLT000028',
    'nama_wilayah' => 'KLATEN, CEPER',
    'kode_cabang' => 'KLT',
  ),
  604 => 
  array (
    'kode_wilayah' => 'WKLT000029',
    'nama_wilayah' => 'SLEMAN, TEMPEL',
    'kode_cabang' => 'KLT',
  ),
  605 => 
  array (
    'kode_wilayah' => 'WKLT000030',
    'nama_wilayah' => 'SRAGEN, MASARAN',
    'kode_cabang' => 'KLT',
  ),
  606 => 
  array (
    'kode_wilayah' => 'WKLT000031',
    'nama_wilayah' => 'SURAKARTA, JEBRES',
    'kode_cabang' => 'KLT',
  ),
  607 => 
  array (
    'kode_wilayah' => 'WKLT000032',
    'nama_wilayah' => 'SUKOHARJO, GATAK',
    'kode_cabang' => 'KLT',
  ),
  608 => 
  array (
    'kode_wilayah' => 'WKLT000033',
    'nama_wilayah' => 'SLEMAN, PAKEM',
    'kode_cabang' => 'KLT',
  ),
  609 => 
  array (
    'kode_wilayah' => 'WKLT000034',
    'nama_wilayah' => 'SLEMAN, KALASAN',
    'kode_cabang' => 'KLT',
  ),
  610 => 
  array (
    'kode_wilayah' => 'WKLT000035',
    'nama_wilayah' => 'SUKOHARJO, KARTASURA',
    'kode_cabang' => 'KLT',
  ),
  611 => 
  array (
    'kode_wilayah' => 'WKLT000036',
    'nama_wilayah' => 'KLATEN, PASAT TEGALGONDO',
    'kode_cabang' => 'KLT',
  ),
  612 => 
  array (
    'kode_wilayah' => 'WKLT000037',
    'nama_wilayah' => 'SLEMAN, PASAR JANGKANG',
    'kode_cabang' => 'KLT',
  ),
  613 => 
  array (
    'kode_wilayah' => 'WKLT000038',
    'nama_wilayah' => 'SURAKARTA, PASAR JONGKE',
    'kode_cabang' => 'KLT',
  ),
  614 => 
  array (
    'kode_wilayah' => 'WKLT000039',
    'nama_wilayah' => 'BANTUL, PIYUNGAN',
    'kode_cabang' => 'KLT',
  ),
  615 => 
  array (
    'kode_wilayah' => 'WKLT000040',
    'nama_wilayah' => 'BOYOLALI, PASAR PENGGING',
    'kode_cabang' => 'KLT',
  ),
  616 => 
  array (
    'kode_wilayah' => 'WKLT000041',
    'nama_wilayah' => 'SUKOHARJO, SUKOHARJO',
    'kode_cabang' => 'KLT',
  ),
  617 => 
  array (
    'kode_wilayah' => 'WKLT000042',
    'nama_wilayah' => 'BOYOLALI, PASAR NEPEN',
    'kode_cabang' => 'KLT',
  ),
  618 => 
  array (
    'kode_wilayah' => 'WKLT000043',
    'nama_wilayah' => 'SLEMAN, PASAR PRAMBANAN',
    'kode_cabang' => 'KLT',
  ),
  619 => 
  array (
    'kode_wilayah' => 'WKLT000044',
    'nama_wilayah' => 'BANTUL, KASIHAN',
    'kode_cabang' => 'KLT',
  ),
  620 => 
  array (
    'kode_wilayah' => 'WKLT000045',
    'nama_wilayah' => 'YOGYAKARTA, KOTAGEDE',
    'kode_cabang' => 'KLT',
  ),
  621 => 
  array (
    'kode_wilayah' => 'WKLT000046',
    'nama_wilayah' => 'SLEMAN, BERBAH',
    'kode_cabang' => 'KLT',
  ),
  622 => 
  array (
    'kode_wilayah' => 'WKLT000047',
    'nama_wilayah' => 'KULON PROGO, WATES',
    'kode_cabang' => 'KLT',
  ),
  623 => 
  array (
    'kode_wilayah' => 'WKLT000048',
    'nama_wilayah' => 'KLATEN, PASAR KLATEN',
    'kode_cabang' => 'KLT',
  ),
  624 => 
  array (
    'kode_wilayah' => 'WKLT000049',
    'nama_wilayah' => 'KLATEN, PASAR  TANJUNG',
    'kode_cabang' => 'KLT',
  ),
  625 => 
  array (
    'kode_wilayah' => 'WKLT000050',
    'nama_wilayah' => 'BOYOLALI, PASAR AMPEL',
    'kode_cabang' => 'KLT',
  ),
  626 => 
  array (
    'kode_wilayah' => 'WKLT000051',
    'nama_wilayah' => 'SLEMAN, TURI',
    'kode_cabang' => 'KLT',
  ),
  627 => 
  array (
    'kode_wilayah' => 'WKLT000052',
    'nama_wilayah' => 'WONOGIRI, WONOGIRI',
    'kode_cabang' => 'KLT',
  ),
  628 => 
  array (
    'kode_wilayah' => 'WKLT000053',
    'nama_wilayah' => 'SRAGEN, GONDANG',
    'kode_cabang' => 'KLT',
  ),
  629 => 
  array (
    'kode_wilayah' => 'WKLT000054',
    'nama_wilayah' => 'SRAGEN, KARANGMALANG',
    'kode_cabang' => 'KLT',
  ),
  630 => 
  array (
    'kode_wilayah' => 'WKLT000055',
    'nama_wilayah' => 'SURAKARTA, BANJARSARI',
    'kode_cabang' => 'KLT',
  ),
  631 => 
  array (
    'kode_wilayah' => 'WKLT000056',
    'nama_wilayah' => 'KLATEN, JATINOM',
    'kode_cabang' => 'KLT',
  ),
  632 => 
  array (
    'kode_wilayah' => 'WKLT000057',
    'nama_wilayah' => 'KLATEN, TRUCUK',
    'kode_cabang' => 'KLT',
  ),
  633 => 
  array (
    'kode_wilayah' => 'WKLT000058',
    'nama_wilayah' => 'SLEMAN, PASAR REJODANI',
    'kode_cabang' => 'KLT',
  ),
  634 => 
  array (
    'kode_wilayah' => 'WKLT000059',
    'nama_wilayah' => 'SLEMAN, SEYENGAN',
    'kode_cabang' => 'KLT',
  ),
  635 => 
  array (
    'kode_wilayah' => 'WKLT000060',
    'nama_wilayah' => 'SUKOHARJO, TAWANGSARI',
    'kode_cabang' => 'KLT',
  ),
  636 => 
  array (
    'kode_wilayah' => 'WKLT000061',
    'nama_wilayah' => 'BOYOLALI, PASAR KARANG GEDE',
    'kode_cabang' => 'KLT',
  ),
  637 => 
  array (
    'kode_wilayah' => 'WKLT000062',
    'nama_wilayah' => 'WONOGORI, PASAR NGADIROJO',
    'kode_cabang' => 'KLT',
  ),
  638 => 
  array (
    'kode_wilayah' => 'WKLT000063',
    'nama_wilayah' => 'KARANGANYAR, MATESEH',
    'kode_cabang' => 'KLT',
  ),
  639 => 
  array (
    'kode_wilayah' => 'WKLT000064',
    'nama_wilayah' => 'BOYOLALI, PASAR KACANGAN',
    'kode_cabang' => 'KLT',
  ),
  640 => 
  array (
    'kode_wilayah' => 'WKLT000065',
    'nama_wilayah' => 'GUNUNG KIDUL, NGAWEN',
    'kode_cabang' => 'KLT',
  ),
  641 => 
  array (
    'kode_wilayah' => 'WKLT000066',
    'nama_wilayah' => 'SLEMAN, PASAR TEMPEL',
    'kode_cabang' => 'KLT',
  ),
  642 => 
  array (
    'kode_wilayah' => 'WKLT000067',
    'nama_wilayah' => 'SUKOHARJO, BAKI',
    'kode_cabang' => 'KLT',
  ),
  643 => 
  array (
    'kode_wilayah' => 'WKLT000068',
    'nama_wilayah' => 'KLATEN, PASAR MENGGAH',
    'kode_cabang' => 'KLT',
  ),
  644 => 
  array (
    'kode_wilayah' => 'WKLT000069',
    'nama_wilayah' => 'WONOGIRI, PASAR KOTA WONOGIRI',
    'kode_cabang' => 'KLT',
  ),
  645 => 
  array (
    'kode_wilayah' => 'WKLT000070',
    'nama_wilayah' => 'GUNUNG KIDUL, PASAR PONJONG',
    'kode_cabang' => 'KLT',
  ),
  646 => 
  array (
    'kode_wilayah' => 'WKLT000071',
    'nama_wilayah' => 'GUNUNG KIDUL, KARANGMOJO',
    'kode_cabang' => 'KLT',
  ),
  647 => 
  array (
    'kode_wilayah' => 'WKLT000072',
    'nama_wilayah' => 'WONOGIRI, MANYARAN',
    'kode_cabang' => 'KLT',
  ),
  648 => 
  array (
    'kode_wilayah' => 'WKLT000073',
    'nama_wilayah' => 'SUKOHARJO, BULU',
    'kode_cabang' => 'KLT',
  ),
  649 => 
  array (
    'kode_wilayah' => 'WKLT000074',
    'nama_wilayah' => 'MAGELANG, BOROBUDUR',
    'kode_cabang' => 'KLT',
  ),
  650 => 
  array (
    'kode_wilayah' => 'WKLT000075',
    'nama_wilayah' => 'KLATEN, DELANGGU',
    'kode_cabang' => 'KLT',
  ),
  651 => 
  array (
    'kode_wilayah' => 'WKLT000076',
    'nama_wilayah' => 'KLATEN, KLATEN TENGAH',
    'kode_cabang' => 'KLT',
  ),
  652 => 
  array (
    'kode_wilayah' => 'WKLT000077',
    'nama_wilayah' => 'KLATEN, KLATEN UTARA',
    'kode_cabang' => 'KLT',
  ),
  653 => 
  array (
    'kode_wilayah' => 'WKLT000078',
    'nama_wilayah' => 'SURAKARTA, PS KLIWION',
    'kode_cabang' => 'KLT',
  ),
  654 => 
  array (
    'kode_wilayah' => 'WKLT000079',
    'nama_wilayah' => 'SLEMAN, GODEAN',
    'kode_cabang' => 'KLT',
  ),
  655 => 
  array (
    'kode_wilayah' => 'WKLT000080',
    'nama_wilayah' => 'BOYOLALI, PASAR GAGAN',
    'kode_cabang' => 'KLT',
  ),
  656 => 
  array (
    'kode_wilayah' => 'WKLT000081',
    'nama_wilayah' => 'SLEMAN, DEPOK',
    'kode_cabang' => 'KLT',
  ),
  657 => 
  array (
    'kode_wilayah' => 'WKLT000082',
    'nama_wilayah' => 'BANTUL, BANTUL',
    'kode_cabang' => 'KLT',
  ),
  658 => 
  array (
    'kode_wilayah' => 'WKLT000083',
    'nama_wilayah' => 'BOYOLALI, CEPOGO',
    'kode_cabang' => 'KLT',
  ),
  659 => 
  array (
    'kode_wilayah' => 'WKLT000084',
    'nama_wilayah' => 'KLATEN, JUWIRING',
    'kode_cabang' => 'KLT',
  ),
  660 => 
  array (
    'kode_wilayah' => 'WKLT000085',
    'nama_wilayah' => 'KLATEN, TULUNG',
    'kode_cabang' => 'KLT',
  ),
  661 => 
  array (
    'kode_wilayah' => 'WKLT000086',
    'nama_wilayah' => 'BANTUL, BANGUNTAPAN',
    'kode_cabang' => 'KLT',
  ),
  662 => 
  array (
    'kode_wilayah' => 'WKLT000087',
    'nama_wilayah' => 'SLEMAN, MLATI',
    'kode_cabang' => 'KLT',
  ),
  663 => 
  array (
    'kode_wilayah' => 'WKLT000088',
    'nama_wilayah' => 'SLEMAN,SLEMAN',
    'kode_cabang' => 'KLT',
  ),
  664 => 
  array (
    'kode_wilayah' => 'WKLT000089',
    'nama_wilayah' => 'KARANGANYAR, MOJOGEDANG',
    'kode_cabang' => 'KLT',
  ),
  665 => 
  array (
    'kode_wilayah' => 'WKLT000090',
    'nama_wilayah' => 'BOYOLALI, MOJOSONGO',
    'kode_cabang' => 'KLT',
  ),
  666 => 
  array (
    'kode_wilayah' => 'WKLT000091',
    'nama_wilayah' => 'KARANGANYAR, COLOMADU',
    'kode_cabang' => 'KLT',
  ),
  667 => 
  array (
    'kode_wilayah' => 'WKLT000092',
    'nama_wilayah' => 'SLEMAN, PASAR GODEAN',
    'kode_cabang' => 'KLT',
  ),
  668 => 
  array (
    'kode_wilayah' => 'WKLT000093',
    'nama_wilayah' => 'KULON PROGO, GALUR',
    'kode_cabang' => 'KLT',
  ),
  669 => 
  array (
    'kode_wilayah' => 'WKLT000094',
    'nama_wilayah' => 'BOYOLALI, BANYUDONO',
    'kode_cabang' => 'KLT',
  ),
  670 => 
  array (
    'kode_wilayah' => 'WKLT000095',
    'nama_wilayah' => 'MAGELANG, MAGELANG UTARA',
    'kode_cabang' => 'KLT',
  ),
  671 => 
  array (
    'kode_wilayah' => 'WKLT000096',
    'nama_wilayah' => 'MAGELANG, GRABAG',
    'kode_cabang' => 'KLT',
  ),
  672 => 
  array (
    'kode_wilayah' => 'WKLT000097',
    'nama_wilayah' => 'WONOGIRI, WURYANTORO',
    'kode_cabang' => 'KLT',
  ),
  673 => 
  array (
    'kode_wilayah' => 'WKLT000098',
    'nama_wilayah' => 'SUKOHARJO, MOJOLABAN',
    'kode_cabang' => 'KLT',
  ),
  674 => 
  array (
    'kode_wilayah' => 'WKLT000099',
    'nama_wilayah' => 'YOGYAKARTA, MANTRIJERON',
    'kode_cabang' => 'KLT',
  ),
  675 => 
  array (
    'kode_wilayah' => 'WKLT000100',
    'nama_wilayah' => 'KLATEN, KEBONARUM',
    'kode_cabang' => 'KLT',
  ),
  676 => 
  array (
    'kode_wilayah' => 'WKLT000101',
    'nama_wilayah' => 'KLATEN, JOGONALAN',
    'kode_cabang' => 'KLT',
  ),
  677 => 
  array (
    'kode_wilayah' => 'WKLT000102',
    'nama_wilayah' => 'KLATEN, MANISRENGGO',
    'kode_cabang' => 'KLT',
  ),
  678 => 
  array (
    'kode_wilayah' => 'WKLT000103',
    'nama_wilayah' => 'KLATEN, KARANGDOWO',
    'kode_cabang' => 'KLT',
  ),
  679 => 
  array (
    'kode_wilayah' => 'WKLT000104',
    'nama_wilayah' => 'KARANGANYAR, JATEN',
    'kode_cabang' => 'KLT',
  ),
  680 => 
  array (
    'kode_wilayah' => 'WKLT000105',
    'nama_wilayah' => 'KARANGANYAR, JATEN',
    'kode_cabang' => 'KLT',
  ),
  681 => 
  array (
    'kode_wilayah' => 'WKLT000106',
    'nama_wilayah' => 'SUKOHARJO, WERU',
    'kode_cabang' => 'KLT',
  ),
  682 => 
  array (
    'kode_wilayah' => 'WKLT000107',
    'nama_wilayah' => 'WONOGIRI, PURWANTORO',
    'kode_cabang' => 'KLT',
  ),
  683 => 
  array (
    'kode_wilayah' => 'WKLT000108',
    'nama_wilayah' => 'WONOGIRI, PRACIMANTORO',
    'kode_cabang' => 'KLT',
  ),
  684 => 
  array (
    'kode_wilayah' => 'WKLT000109',
    'nama_wilayah' => 'WONOGIRI, GIRIWOYO',
    'kode_cabang' => 'KLT',
  ),
  685 => 
  array (
    'kode_wilayah' => 'WKLT000110',
    'nama_wilayah' => 'WONOGIRI, BATURETNO',
    'kode_cabang' => 'KLT',
  ),
  686 => 
  array (
    'kode_wilayah' => 'WKLT000111',
    'nama_wilayah' => 'SRAGEN, SRAGEN',
    'kode_cabang' => 'KLT',
  ),
  687 => 
  array (
    'kode_wilayah' => 'WKLT000112',
    'nama_wilayah' => 'SRAGEN, SUKODONO',
    'kode_cabang' => 'KLT',
  ),
  688 => 
  array (
    'kode_wilayah' => 'WKLT000113',
    'nama_wilayah' => 'KLATEN, BAYAT',
    'kode_cabang' => 'KLT',
  ),
  689 => 
  array (
    'kode_wilayah' => 'WKLT000114',
    'nama_wilayah' => 'GUNUNG KIDUL , SEMANU',
    'kode_cabang' => 'KLT',
  ),
  690 => 
  array (
    'kode_wilayah' => 'WKLT000115',
    'nama_wilayah' => 'MAGELANG, MUNGKID',
    'kode_cabang' => 'KLT',
  ),
  691 => 
  array (
    'kode_wilayah' => 'WKLT000116',
    'nama_wilayah' => 'KLATEN, GERGUNUNG',
    'kode_cabang' => 'KLT',
  ),
  692 => 
  array (
    'kode_wilayah' => 'WKLT000117',
    'nama_wilayah' => 'KLATEN, PASAR GENTONGAN',
    'kode_cabang' => 'KLT',
  ),
  693 => 
  array (
    'kode_wilayah' => 'WKLT000118',
    'nama_wilayah' => 'BANTUL, JETIS',
    'kode_cabang' => 'KLT',
  ),
  694 => 
  array (
    'kode_wilayah' => 'WKLT000119',
    'nama_wilayah' => 'MADIUN, MADIUN',
    'kode_cabang' => 'KLT',
  ),
  695 => 
  array (
    'kode_wilayah' => 'WKLT000120',
    'nama_wilayah' => 'BOYOLALI, SAMBI',
    'kode_cabang' => 'KLT',
  ),
  696 => 
  array (
    'kode_wilayah' => 'WKLT000121',
    'nama_wilayah' => 'BOYOLALI, NGEMPLAK',
    'kode_cabang' => 'KLT',
  ),
  697 => 
  array (
    'kode_wilayah' => 'WKLT000122',
    'nama_wilayah' => 'SURAKARTA, SERENGAN',
    'kode_cabang' => 'KLT',
  ),
  698 => 
  array (
    'kode_wilayah' => 'WKLT000123',
    'nama_wilayah' => 'SRAGEN, PASAR BUNDER',
    'kode_cabang' => 'KLT',
  ),
  699 => 
  array (
    'kode_wilayah' => 'WKLT000124',
    'nama_wilayah' => 'SURAKARTA, LAWEYAN',
    'kode_cabang' => 'KLT',
  ),
  700 => 
  array (
    'kode_wilayah' => 'WKLT000125',
    'nama_wilayah' => 'BANTUL, IMOGIRI',
    'kode_cabang' => 'KLT',
  ),
  701 => 
  array (
    'kode_wilayah' => 'WKLT000126',
    'nama_wilayah' => 'KARANGANYAR, WONOSARI',
    'kode_cabang' => 'KLT',
  ),
  702 => 
  array (
    'kode_wilayah' => 'WKLT000127',
    'nama_wilayah' => 'YOGYAKARTA, PASAR BRINGHARJO',
    'kode_cabang' => 'KLT',
  ),
  703 => 
  array (
    'kode_wilayah' => 'WKLT000128',
    'nama_wilayah' => 'SLEMAN, MOYUDAN',
    'kode_cabang' => 'KLT',
  ),
  704 => 
  array (
    'kode_wilayah' => 'WKLT000129',
    'nama_wilayah' => 'KLATEN, KALIKOTES',
    'kode_cabang' => 'KLT',
  ),
  705 => 
  array (
    'kode_wilayah' => 'WKLT000130',
    'nama_wilayah' => 'MAGELANG, MAGELANG SELATAN',
    'kode_cabang' => 'KLT',
  ),
  706 => 
  array (
    'kode_wilayah' => 'WKLT000131',
    'nama_wilayah' => 'SLEMAN, NGAGLIK',
    'kode_cabang' => 'KLT',
  ),
  707 => 
  array (
    'kode_wilayah' => 'WKLT000132',
    'nama_wilayah' => 'KARANGANYAR, JUMANTONO',
    'kode_cabang' => 'KLT',
  ),
  708 => 
  array (
    'kode_wilayah' => 'WKLT000133',
    'nama_wilayah' => 'BOYOLALI, SUSUKAN',
    'kode_cabang' => 'KLT',
  ),
  709 => 
  array (
    'kode_wilayah' => 'WKLT000134',
    'nama_wilayah' => 'BOYOLALI, BOYOLALI',
    'kode_cabang' => 'KLT',
  ),
  710 => 
  array (
    'kode_wilayah' => 'WKLT000135',
    'nama_wilayah' => 'KARANGANYAR, PS KALIOSO',
    'kode_cabang' => 'KLT',
  ),
  711 => 
  array (
    'kode_wilayah' => 'WKLT000136',
    'nama_wilayah' => 'MAGELANG, TEGALREJO',
    'kode_cabang' => 'KLT',
  ),
  712 => 
  array (
    'kode_wilayah' => 'WKLT000137',
    'nama_wilayah' => 'SRAGEN, PASAR GEMOLONG',
    'kode_cabang' => 'KLT',
  ),
  713 => 
  array (
    'kode_wilayah' => 'WKLT000138',
    'nama_wilayah' => 'SUKOHARJO, GROGOL',
    'kode_cabang' => 'KLT',
  ),
  714 => 
  array (
    'kode_wilayah' => 'WKLT000139',
    'nama_wilayah' => 'MAGELANG, MAGELANG TENGAH',
    'kode_cabang' => 'KLT',
  ),
  715 => 
  array (
    'kode_wilayah' => 'WKLT000140',
    'nama_wilayah' => 'MAGELANG, PASAR SALAMAN',
    'kode_cabang' => 'KLT',
  ),
  716 => 
  array (
    'kode_wilayah' => 'WKLT000141',
    'nama_wilayah' => 'MAGELANG, MERTOYUDAN',
    'kode_cabang' => 'KLT',
  ),
  717 => 
  array (
    'kode_wilayah' => 'WKLT000142',
    'nama_wilayah' => 'YOGYAKARTA, MERGANGSAN',
    'kode_cabang' => 'KLT',
  ),
  718 => 
  array (
    'kode_wilayah' => 'WKLT000143',
    'nama_wilayah' => 'NGAWI, NGAWI',
    'kode_cabang' => 'KLT',
  ),
  719 => 
  array (
    'kode_wilayah' => 'WKLT000144',
    'nama_wilayah' => 'MAGETAN, MAGETAN',
    'kode_cabang' => 'KLT',
  ),
  720 => 
  array (
    'kode_wilayah' => 'WMLG000001',
    'nama_wilayah' => 'Turen',
    'kode_cabang' => 'MLG',
  ),
  721 => 
  array (
    'kode_wilayah' => 'WMLG000002',
    'nama_wilayah' => 'Bululawang',
    'kode_cabang' => 'MLG',
  ),
  722 => 
  array (
    'kode_wilayah' => 'WMLG000003',
    'nama_wilayah' => 'Kedungkandang',
    'kode_cabang' => 'MLG',
  ),
  723 => 
  array (
    'kode_wilayah' => 'WMLG000004',
    'nama_wilayah' => 'Wajak',
    'kode_cabang' => 'MLG',
  ),
  724 => 
  array (
    'kode_wilayah' => 'WMLG000005',
    'nama_wilayah' => 'Klojen',
    'kode_cabang' => 'MLG',
  ),
  725 => 
  array (
    'kode_wilayah' => 'WMLG000006',
    'nama_wilayah' => 'Sukun',
    'kode_cabang' => 'MLG',
  ),
  726 => 
  array (
    'kode_wilayah' => 'WMLG000007',
    'nama_wilayah' => 'Dampit',
    'kode_cabang' => 'MLG',
  ),
  727 => 
  array (
    'kode_wilayah' => 'WMLG000008',
    'nama_wilayah' => 'Batu',
    'kode_cabang' => 'MLG',
  ),
  728 => 
  array (
    'kode_wilayah' => 'WMLG000009',
    'nama_wilayah' => 'Kepanjen',
    'kode_cabang' => 'MLG',
  ),
  729 => 
  array (
    'kode_wilayah' => 'WMLG000010',
    'nama_wilayah' => 'Gondanglegi',
    'kode_cabang' => 'MLG',
  ),
  730 => 
  array (
    'kode_wilayah' => 'WMLG000011',
    'nama_wilayah' => 'Blimbing',
    'kode_cabang' => 'MLG',
  ),
  731 => 
  array (
    'kode_wilayah' => 'WMLG000012',
    'nama_wilayah' => 'Pakisaji',
    'kode_cabang' => 'MLG',
  ),
  732 => 
  array (
    'kode_wilayah' => 'WMLG000013',
    'nama_wilayah' => 'Pakis',
    'kode_cabang' => 'MLG',
  ),
  733 => 
  array (
    'kode_wilayah' => 'WMLG000014',
    'nama_wilayah' => 'Tumpang',
    'kode_cabang' => 'MLG',
  ),
  734 => 
  array (
    'kode_wilayah' => 'WMLG000015',
    'nama_wilayah' => 'Poncokusumo',
    'kode_cabang' => 'MLG',
  ),
  735 => 
  array (
    'kode_wilayah' => 'WMLG000016',
    'nama_wilayah' => 'Wagir',
    'kode_cabang' => 'MLG',
  ),
  736 => 
  array (
    'kode_wilayah' => 'WMLG000017',
    'nama_wilayah' => 'Singosari',
    'kode_cabang' => 'MLG',
  ),
  737 => 
  array (
    'kode_wilayah' => 'WMLG000018',
    'nama_wilayah' => 'Lawang',
    'kode_cabang' => 'MLG',
  ),
  738 => 
  array (
    'kode_wilayah' => 'WMLG000023',
    'nama_wilayah' => 'Karangploso',
    'kode_cabang' => 'MLG',
  ),
  739 => 
  array (
    'kode_wilayah' => 'WMLG000024',
    'nama_wilayah' => 'Sumberpucung',
    'kode_cabang' => 'MLG',
  ),
  740 => 
  array (
    'kode_wilayah' => 'WMLG000026',
    'nama_wilayah' => 'Lowokwaru',
    'kode_cabang' => 'MLG',
  ),
  741 => 
  array (
    'kode_wilayah' => 'WMLG000027',
    'nama_wilayah' => 'Blitar Kota',
    'kode_cabang' => 'MLG',
  ),
  742 => 
  array (
    'kode_wilayah' => 'WMLG000028',
    'nama_wilayah' => 'Blitar Kabupaten',
    'kode_cabang' => 'MLG',
  ),
  743 => 
  array (
    'kode_wilayah' => 'WPST000001',
    'nama_wilayah' => 'BANDUNG',
    'kode_cabang' => 'PST',
  ),
  744 => 
  array (
    'kode_wilayah' => 'WPST000002',
    'nama_wilayah' => 'SUKABUMI',
    'kode_cabang' => 'PST',
  ),
  745 => 
  array (
    'kode_wilayah' => 'WPST000003',
    'nama_wilayah' => 'CIREBON',
    'kode_cabang' => 'PST',
  ),
  746 => 
  array (
    'kode_wilayah' => 'WPST000004',
    'nama_wilayah' => 'TANGERANG',
    'kode_cabang' => 'PST',
  ),
  747 => 
  array (
    'kode_wilayah' => 'WPST000005',
    'nama_wilayah' => 'UNDIFINED',
    'kode_cabang' => 'PST',
  ),
  748 => 
  array (
    'kode_wilayah' => 'WPWK000001',
    'nama_wilayah' => 'PURWAKARTA KOTA',
    'kode_cabang' => 'PWK',
  ),
  749 => 
  array (
    'kode_wilayah' => 'WPWK000002',
    'nama_wilayah' => 'SUBANG KOTA',
    'kode_cabang' => 'PWK',
  ),
  750 => 
  array (
    'kode_wilayah' => 'WPWK000003',
    'nama_wilayah' => 'KARAWANG TIMUR',
    'kode_cabang' => 'PWK',
  ),
  751 => 
  array (
    'kode_wilayah' => 'WPWK000004',
    'nama_wilayah' => 'CIPEUNDEUY',
    'kode_cabang' => 'PWK',
  ),
  752 => 
  array (
    'kode_wilayah' => 'WPWK000005',
    'nama_wilayah' => 'PASAR SENEN',
    'kode_cabang' => 'PWK',
  ),
  753 => 
  array (
    'kode_wilayah' => 'WPWK000006',
    'nama_wilayah' => 'PLERED',
    'kode_cabang' => 'PWK',
  ),
  754 => 
  array (
    'kode_wilayah' => 'WPWK000007',
    'nama_wilayah' => 'BLANAKAN',
    'kode_cabang' => 'PWK',
  ),
  755 => 
  array (
    'kode_wilayah' => 'WPWK000008',
    'nama_wilayah' => 'SUKAMANDI',
    'kode_cabang' => 'PWK',
  ),
  756 => 
  array (
    'kode_wilayah' => 'WPWK000009',
    'nama_wilayah' => 'SUKATANI',
    'kode_cabang' => 'PWK',
  ),
  757 => 
  array (
    'kode_wilayah' => 'WPWK000010',
    'nama_wilayah' => 'CILALAWI',
    'kode_cabang' => 'PWK',
  ),
  758 => 
  array (
    'kode_wilayah' => 'WPWK000011',
    'nama_wilayah' => 'KOSAMBI',
    'kode_cabang' => 'PWK',
  ),
  759 => 
  array (
    'kode_wilayah' => 'WPWK000012',
    'nama_wilayah' => 'CIKAMPEK',
    'kode_cabang' => 'PWK',
  ),
  760 => 
  array (
    'kode_wilayah' => 'WPWK000013',
    'nama_wilayah' => 'WANAYASA',
    'kode_cabang' => 'PWK',
  ),
  761 => 
  array (
    'kode_wilayah' => 'WPWK000014',
    'nama_wilayah' => 'PASAR REBO',
    'kode_cabang' => 'PWK',
  ),
  762 => 
  array (
    'kode_wilayah' => 'WPWK000015',
    'nama_wilayah' => 'JALAN CAGAK',
    'kode_cabang' => 'PWK',
  ),
  763 => 
  array (
    'kode_wilayah' => 'WPWK000016',
    'nama_wilayah' => 'KASOMALANG',
    'kode_cabang' => 'PWK',
  ),
  764 => 
  array (
    'kode_wilayah' => 'WPWK000017',
    'nama_wilayah' => 'BOJONG SAWIT',
    'kode_cabang' => 'PWK',
  ),
  765 => 
  array (
    'kode_wilayah' => 'WPWK000018',
    'nama_wilayah' => 'JATILUHUR',
    'kode_cabang' => 'PWK',
  ),
  766 => 
  array (
    'kode_wilayah' => 'WPWK000019',
    'nama_wilayah' => 'LEUWI PANJANG',
    'kode_cabang' => 'PWK',
  ),
  767 => 
  array (
    'kode_wilayah' => 'WPWK000020',
    'nama_wilayah' => 'CIRATA',
    'kode_cabang' => 'PWK',
  ),
  768 => 
  array (
    'kode_wilayah' => 'WPWK000021',
    'nama_wilayah' => 'DARANGDAN',
    'kode_cabang' => 'PWK',
  ),
  769 => 
  array (
    'kode_wilayah' => 'WPWK000022',
    'nama_wilayah' => 'CITEKO',
    'kode_cabang' => 'PWK',
  ),
  770 => 
  array (
    'kode_wilayah' => 'WPWK000023',
    'nama_wilayah' => 'CIASEM',
    'kode_cabang' => 'PWK',
  ),
  771 => 
  array (
    'kode_wilayah' => 'WPWK000024',
    'nama_wilayah' => 'PAMANUKAN',
    'kode_cabang' => 'PWK',
  ),
  772 => 
  array (
    'kode_wilayah' => 'WPWK000025',
    'nama_wilayah' => 'PAGADEN',
    'kode_cabang' => 'PWK',
  ),
  773 => 
  array (
    'kode_wilayah' => 'WPWK000026',
    'nama_wilayah' => 'RENGASDENGKLOK',
    'kode_cabang' => 'PWK',
  ),
  774 => 
  array (
    'kode_wilayah' => 'WPWK000028',
    'nama_wilayah' => 'KALIJATI',
    'kode_cabang' => 'PWK',
  ),
  775 => 
  array (
    'kode_wilayah' => 'WPWK000029',
    'nama_wilayah' => 'CILAMAYA',
    'kode_cabang' => 'PWK',
  ),
  776 => 
  array (
    'kode_wilayah' => 'WPWK000030',
    'nama_wilayah' => 'PURWADADI',
    'kode_cabang' => 'PWK',
  ),
  777 => 
  array (
    'kode_wilayah' => 'WPWK000031',
    'nama_wilayah' => 'PABUARAN',
    'kode_cabang' => 'PWK',
  ),
  778 => 
  array (
    'kode_wilayah' => 'WPWK000032',
    'nama_wilayah' => 'SADANG',
    'kode_cabang' => 'PWK',
  ),
  779 => 
  array (
    'kode_wilayah' => 'WPWK000033',
    'nama_wilayah' => 'SIMPANG',
    'kode_cabang' => 'PWK',
  ),
  780 => 
  array (
    'kode_wilayah' => 'WPWK000034',
    'nama_wilayah' => 'CIATER',
    'kode_cabang' => 'PWK',
  ),
  781 => 
  array (
    'kode_wilayah' => 'WPWK000035',
    'nama_wilayah' => 'MARACANG',
    'kode_cabang' => 'PWK',
  ),
  782 => 
  array (
    'kode_wilayah' => 'WPWK000036',
    'nama_wilayah' => 'CIBATU',
    'kode_cabang' => 'PWK',
  ),
  783 => 
  array (
    'kode_wilayah' => 'WPWK000037',
    'nama_wilayah' => 'DANGDEUR',
    'kode_cabang' => 'PWK',
  ),
  784 => 
  array (
    'kode_wilayah' => 'WPWK000038',
    'nama_wilayah' => 'CISOMANG',
    'kode_cabang' => 'PWK',
  ),
  785 => 
  array (
    'kode_wilayah' => 'WPWK000039',
    'nama_wilayah' => 'CIKALONG KULON',
    'kode_cabang' => 'PWK',
  ),
  786 => 
  array (
    'kode_wilayah' => 'WPWK000040',
    'nama_wilayah' => 'CITALANG',
    'kode_cabang' => 'PWK',
  ),
  787 => 
  array (
    'kode_wilayah' => 'WPWK000041',
    'nama_wilayah' => 'PASAWAHAN',
    'kode_cabang' => 'PWK',
  ),
  788 => 
  array (
    'kode_wilayah' => 'WPWK000042',
    'nama_wilayah' => 'KRANJI',
    'kode_cabang' => 'PWK',
  ),
  789 => 
  array (
    'kode_wilayah' => 'WPWK000043',
    'nama_wilayah' => 'CIRANGKONG',
    'kode_cabang' => 'PWK',
  ),
  790 => 
  array (
    'kode_wilayah' => 'WPWK000044',
    'nama_wilayah' => 'CIMAHI PWK',
    'kode_cabang' => 'PWK',
  ),
  791 => 
  array (
    'kode_wilayah' => 'WPWK000045',
    'nama_wilayah' => 'CIJUNTI',
    'kode_cabang' => 'PWK',
  ),
  792 => 
  array (
    'kode_wilayah' => 'WPWK000046',
    'nama_wilayah' => 'CIBARUSAH',
    'kode_cabang' => 'PWK',
  ),
  793 => 
  array (
    'kode_wilayah' => 'WPWK000047',
    'nama_wilayah' => 'SERANG',
    'kode_cabang' => 'PWK',
  ),
  794 => 
  array (
    'kode_wilayah' => 'WPWK000048',
    'nama_wilayah' => 'LOJI',
    'kode_cabang' => 'PWK',
  ),
  795 => 
  array (
    'kode_wilayah' => 'WPWK000049',
    'nama_wilayah' => 'CIKARANG',
    'kode_cabang' => 'PWK',
  ),
  796 => 
  array (
    'kode_wilayah' => 'WPWK000050',
    'nama_wilayah' => 'KARAWANG BARAT',
    'kode_cabang' => 'PWK',
  ),
  797 => 
  array (
    'kode_wilayah' => 'WPWK000051',
    'nama_wilayah' => 'INDRAMAYU KOTA',
    'kode_cabang' => 'PWK',
  ),
  798 => 
  array (
    'kode_wilayah' => 'WPWK000052',
    'nama_wilayah' => 'HAURGEULIS',
    'kode_cabang' => 'PWK',
  ),
  799 => 
  array (
    'kode_wilayah' => 'WPWK000053',
    'nama_wilayah' => 'PATROL',
    'kode_cabang' => 'PWK',
  ),
  800 => 
  array (
    'kode_wilayah' => 'WPWK000054',
    'nama_wilayah' => 'SUKRA',
    'kode_cabang' => 'PWK',
  ),
  801 => 
  array (
    'kode_wilayah' => 'WPWK000055',
    'nama_wilayah' => 'COMPRENG',
    'kode_cabang' => 'PWK',
  ),
  802 => 
  array (
    'kode_wilayah' => 'WPWK000056',
    'nama_wilayah' => 'JATIBARANG',
    'kode_cabang' => 'PWK',
  ),
  803 => 
  array (
    'kode_wilayah' => 'WPWK000057',
    'nama_wilayah' => 'ERETAN',
    'kode_cabang' => 'PWK',
  ),
  804 => 
  array (
    'kode_wilayah' => 'WPWK000058',
    'nama_wilayah' => 'JOHAR',
    'kode_cabang' => 'PWK',
  ),
  805 => 
  array (
    'kode_wilayah' => 'WPWK000059',
    'nama_wilayah' => 'WADAS',
    'kode_cabang' => 'PWK',
  ),
  806 => 
  array (
    'kode_wilayah' => 'WPWK000060',
    'nama_wilayah' => 'BATUJAYA',
    'kode_cabang' => 'PWK',
  ),
  807 => 
  array (
    'kode_wilayah' => 'WPWK000061',
    'nama_wilayah' => 'CAMPAKA',
    'kode_cabang' => 'PWK',
  ),
  808 => 
  array (
    'kode_wilayah' => 'WPWK000062',
    'nama_wilayah' => 'CIBUNGUR',
    'kode_cabang' => 'PWK',
  ),
  809 => 
  array (
    'kode_wilayah' => 'WPWK000063',
    'nama_wilayah' => 'JONGGOL',
    'kode_cabang' => 'PWK',
  ),
  810 => 
  array (
    'kode_wilayah' => 'WPWK000064',
    'nama_wilayah' => 'CITEUREUP',
    'kode_cabang' => 'PWK',
  ),
  811 => 
  array (
    'kode_wilayah' => 'WPWK000065',
    'nama_wilayah' => 'PASAR PEMDA',
    'kode_cabang' => 'PWK',
  ),
  812 => 
  array (
    'kode_wilayah' => 'WPWK000066',
    'nama_wilayah' => 'PERBATASAN BEKASI',
    'kode_cabang' => 'PWK',
  ),
  813 => 
  array (
    'kode_wilayah' => 'WPWK000067',
    'nama_wilayah' => 'LEMAHABANG',
    'kode_cabang' => 'PWK',
  ),
  814 => 
  array (
    'kode_wilayah' => 'WPWK000068',
    'nama_wilayah' => 'TANJUNGSIANG',
    'kode_cabang' => 'PWK',
  ),
  815 => 
  array (
    'kode_wilayah' => 'WPWK000069',
    'nama_wilayah' => 'RANCAKALONG',
    'kode_cabang' => 'PWK',
  ),
  816 => 
  array (
    'kode_wilayah' => 'WPWK000070',
    'nama_wilayah' => 'CIPUNAGARA',
    'kode_cabang' => 'PWK',
  ),
  817 => 
  array (
    'kode_wilayah' => 'WPWK000071',
    'nama_wilayah' => 'ANJATAN',
    'kode_cabang' => 'PWK',
  ),
  818 => 
  array (
    'kode_wilayah' => 'WPWK000072',
    'nama_wilayah' => 'PUSAKANAGARA',
    'kode_cabang' => 'PWK',
  ),
  819 => 
  array (
    'kode_wilayah' => 'WPWK000073',
    'nama_wilayah' => 'SEMPUR',
    'kode_cabang' => 'PWK',
  ),
  820 => 
  array (
    'kode_wilayah' => 'WPWK000074',
    'nama_wilayah' => 'BALONGAN',
    'kode_cabang' => 'PWK',
  ),
  821 => 
  array (
    'kode_wilayah' => 'WPWK000075',
    'nama_wilayah' => 'KARANGAMPEL',
    'kode_cabang' => 'PWK',
  ),
  822 => 
  array (
    'kode_wilayah' => 'WPWK000076',
    'nama_wilayah' => 'KANDANGHAUR',
    'kode_cabang' => 'PWK',
  ),
  823 => 
  array (
    'kode_wilayah' => 'WPWK000077',
    'nama_wilayah' => 'LOHBENER',
    'kode_cabang' => 'PWK',
  ),
  824 => 
  array (
    'kode_wilayah' => 'WPWK000078',
    'nama_wilayah' => 'LOSARANG',
    'kode_cabang' => 'PWK',
  ),
  825 => 
  array (
    'kode_wilayah' => 'WPWK000079',
    'nama_wilayah' => 'PASAR CAGAK',
    'kode_cabang' => 'PWK',
  ),
  826 => 
  array (
    'kode_wilayah' => 'WPWK000080',
    'nama_wilayah' => 'PALUMBON',
    'kode_cabang' => 'PWK',
  ),
  827 => 
  array (
    'kode_wilayah' => 'WPWK000081',
    'nama_wilayah' => 'MANIIS',
    'kode_cabang' => 'PWK',
  ),
  828 => 
  array (
    'kode_wilayah' => 'WPWK000082',
    'nama_wilayah' => 'CURUG',
    'kode_cabang' => 'PWK',
  ),
  829 => 
  array (
    'kode_wilayah' => 'WPWK000083',
    'nama_wilayah' => 'MEGA REGENCY',
    'kode_cabang' => 'PWK',
  ),
  830 => 
  array (
    'kode_wilayah' => 'WPWK000084',
    'nama_wilayah' => 'TEMPURAN',
    'kode_cabang' => 'PWK',
  ),
  831 => 
  array (
    'kode_wilayah' => 'WPWK000085',
    'nama_wilayah' => 'RAWAMERTA',
    'kode_cabang' => 'PWK',
  ),
  832 => 
  array (
    'kode_wilayah' => 'WPWK000086',
    'nama_wilayah' => 'JATISARI',
    'kode_cabang' => 'PWK',
  ),
  833 => 
  array (
    'kode_wilayah' => 'WPWK000087',
    'nama_wilayah' => 'SAGALAHERANG',
    'kode_cabang' => 'PWK',
  ),
  834 => 
  array (
    'kode_wilayah' => 'WPWK000088',
    'nama_wilayah' => 'CIKALONG WETAN',
    'kode_cabang' => 'PWK',
  ),
  835 => 
  array (
    'kode_wilayah' => 'WPWK000089',
    'nama_wilayah' => 'PRAPATAN MJL',
    'kode_cabang' => 'PWK',
  ),
  836 => 
  array (
    'kode_wilayah' => 'WPWK000090',
    'nama_wilayah' => 'PRINGKASAP',
    'kode_cabang' => 'PWK',
  ),
  837 => 
  array (
    'kode_wilayah' => 'WPWK000091',
    'nama_wilayah' => 'PATOKBEUSI',
    'kode_cabang' => 'PWK',
  ),
  838 => 
  array (
    'kode_wilayah' => 'WPWK000092',
    'nama_wilayah' => 'WARUNG JERUK',
    'kode_cabang' => 'PWK',
  ),
  839 => 
  array (
    'kode_wilayah' => 'WPWK000093',
    'nama_wilayah' => 'SUKABUNGAH',
    'kode_cabang' => 'PWK',
  ),
  840 => 
  array (
    'kode_wilayah' => 'WPWT000001',
    'nama_wilayah' => 'CILACAP',
    'kode_cabang' => 'PWT',
  ),
  841 => 
  array (
    'kode_wilayah' => 'WPWT000002',
    'nama_wilayah' => 'SEGAMAS, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  842 => 
  array (
    'kode_wilayah' => 'WPWT000003',
    'nama_wilayah' => 'BOBOTSARI, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  843 => 
  array (
    'kode_wilayah' => 'WPWT000004',
    'nama_wilayah' => 'AYAH, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  844 => 
  array (
    'kode_wilayah' => 'WPWT000005',
    'nama_wilayah' => 'GOMBONG, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  845 => 
  array (
    'kode_wilayah' => 'WPWT000006',
    'nama_wilayah' => 'KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  846 => 
  array (
    'kode_wilayah' => 'WPWT000007',
    'nama_wilayah' => 'PURING, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  847 => 
  array (
    'kode_wilayah' => 'WPWT000008',
    'nama_wilayah' => 'BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  848 => 
  array (
    'kode_wilayah' => 'WPWT000009',
    'nama_wilayah' => 'BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  849 => 
  array (
    'kode_wilayah' => 'WPWT000010',
    'nama_wilayah' => 'KEDUNG BANTENG, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  850 => 
  array (
    'kode_wilayah' => 'WPWT000011',
    'nama_wilayah' => 'LARANGAN, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  851 => 
  array (
    'kode_wilayah' => 'WPWT000012',
    'nama_wilayah' => 'BATURADEN, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  852 => 
  array (
    'kode_wilayah' => 'WPWT000013',
    'nama_wilayah' => 'ARCAWINANGUN, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  853 => 
  array (
    'kode_wilayah' => 'WPWT000014',
    'nama_wilayah' => 'SUMBANG/TAMBAK SOGRA',
    'kode_cabang' => 'PWT',
  ),
  854 => 
  array (
    'kode_wilayah' => 'WPWT000015',
    'nama_wilayah' => 'PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  855 => 
  array (
    'kode_wilayah' => 'WPWT000016',
    'nama_wilayah' => 'PASAR WAGE, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  856 => 
  array (
    'kode_wilayah' => 'WPWT000017',
    'nama_wilayah' => 'BOJONGSARI, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  857 => 
  array (
    'kode_wilayah' => 'WPWT000018',
    'nama_wilayah' => 'SOMAWANGI, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  858 => 
  array (
    'kode_wilayah' => 'WPWT000019',
    'nama_wilayah' => 'PABUARAN, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  859 => 
  array (
    'kode_wilayah' => 'WPWT000020',
    'nama_wilayah' => 'PITURUH, PURWOREJO',
    'kode_cabang' => 'PWT',
  ),
  860 => 
  array (
    'kode_wilayah' => 'WPWT000021',
    'nama_wilayah' => 'PEPEDAN, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  861 => 
  array (
    'kode_wilayah' => 'WPWT000022',
    'nama_wilayah' => 'SUMPIUH, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  862 => 
  array (
    'kode_wilayah' => 'WPWT000023',
    'nama_wilayah' => 'KARANG PUCUNG, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  863 => 
  array (
    'kode_wilayah' => 'WPWT000024',
    'nama_wilayah' => 'NUSAWUNGU, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  864 => 
  array (
    'kode_wilayah' => 'WPWT000025',
    'nama_wilayah' => 'BANCARKEMBAR, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  865 => 
  array (
    'kode_wilayah' => 'WPWT000026',
    'nama_wilayah' => 'KEMBARAN, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  866 => 
  array (
    'kode_wilayah' => 'WPWT000027',
    'nama_wilayah' => 'WONOSOBO',
    'kode_cabang' => 'PWT',
  ),
  867 => 
  array (
    'kode_wilayah' => 'WPWT000028',
    'nama_wilayah' => 'CIPOROS, MAJENANG',
    'kode_cabang' => 'PWT',
  ),
  868 => 
  array (
    'kode_wilayah' => 'WPWT000029',
    'nama_wilayah' => 'WANAYASA, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  869 => 
  array (
    'kode_wilayah' => 'WPWT000030',
    'nama_wilayah' => 'KENAYAN PADUREKSO, PURWOREJO',
    'kode_cabang' => 'PWT',
  ),
  870 => 
  array (
    'kode_wilayah' => 'WPWT000031',
    'nama_wilayah' => 'KALIWIRO, WONOSOBO',
    'kode_cabang' => 'PWT',
  ),
  871 => 
  array (
    'kode_wilayah' => 'WPWT000032',
    'nama_wilayah' => 'KUTOWINANGUN, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  872 => 
  array (
    'kode_wilayah' => 'WPWT000033',
    'nama_wilayah' => 'JATISARI, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  873 => 
  array (
    'kode_wilayah' => 'WPWT000034',
    'nama_wilayah' => 'SOKARAJA',
    'kode_cabang' => 'PWT',
  ),
  874 => 
  array (
    'kode_wilayah' => 'WPWT000035',
    'nama_wilayah' => 'KESUGIHAN, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  875 => 
  array (
    'kode_wilayah' => 'WPWT000036',
    'nama_wilayah' => 'PASAR BALEDONO, PURWOREJO',
    'kode_cabang' => 'PWT',
  ),
  876 => 
  array (
    'kode_wilayah' => 'WPWT000037',
    'nama_wilayah' => 'RAWALO, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  877 => 
  array (
    'kode_wilayah' => 'WPWT000038',
    'nama_wilayah' => 'CILONGOK',
    'kode_cabang' => 'PWT',
  ),
  878 => 
  array (
    'kode_wilayah' => 'WPWT000039',
    'nama_wilayah' => 'CILEUMEUH, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  879 => 
  array (
    'kode_wilayah' => 'WPWT000040',
    'nama_wilayah' => 'NUSAWUNGU, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  880 => 
  array (
    'kode_wilayah' => 'WPWT000041',
    'nama_wilayah' => 'KLIWON, TEMANGGUNG',
    'kode_cabang' => 'PWT',
  ),
  881 => 
  array (
    'kode_wilayah' => 'WPWT000042',
    'nama_wilayah' => 'LEGON',
    'kode_cabang' => 'PWT',
  ),
  882 => 
  array (
    'kode_wilayah' => 'WPWT000043',
    'nama_wilayah' => 'MANDIRAJA, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  883 => 
  array (
    'kode_wilayah' => 'WPWT000044',
    'nama_wilayah' => 'PASAR KRETEK, WONOSOBO',
    'kode_cabang' => 'PWT',
  ),
  884 => 
  array (
    'kode_wilayah' => 'WPWT000045',
    'nama_wilayah' => 'PASAR WANGON, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  885 => 
  array (
    'kode_wilayah' => 'WPWT000046',
    'nama_wilayah' => 'PASAR TINGGARJAYA, JATILAWANG',
    'kode_cabang' => 'PWT',
  ),
  886 => 
  array (
    'kode_wilayah' => 'WPWT000047',
    'nama_wilayah' => 'PASAR PAHING, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  887 => 
  array (
    'kode_wilayah' => 'WPWT000048',
    'nama_wilayah' => 'SRUNI, WONOSOBO',
    'kode_cabang' => 'PWT',
  ),
  888 => 
  array (
    'kode_wilayah' => 'WPWT000049',
    'nama_wilayah' => 'SAMPANG, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  889 => 
  array (
    'kode_wilayah' => 'WPWT000050',
    'nama_wilayah' => 'PASAR BOROBUDUR, MAGELANG',
    'kode_cabang' => 'PWT',
  ),
  890 => 
  array (
    'kode_wilayah' => 'WPWT000051',
    'nama_wilayah' => 'REJOWINANGUN, MAGELANG',
    'kode_cabang' => 'PWT',
  ),
  891 => 
  array (
    'kode_wilayah' => 'WPWT000052',
    'nama_wilayah' => 'PASAR PURWOREJO, TEMANGGUNG',
    'kode_cabang' => 'PWT',
  ),
  892 => 
  array (
    'kode_wilayah' => 'WPWT000053',
    'nama_wilayah' => 'SINDURAJA, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  893 => 
  array (
    'kode_wilayah' => 'WPWT000054',
    'nama_wilayah' => 'KEJOBONG, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  894 => 
  array (
    'kode_wilayah' => 'WPWT000055',
    'nama_wilayah' => 'BUAYAN, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  895 => 
  array (
    'kode_wilayah' => 'WPWT000056',
    'nama_wilayah' => 'DUKUH BANDONG, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  896 => 
  array (
    'kode_wilayah' => 'WPWT000057',
    'nama_wilayah' => 'WANADADI, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  897 => 
  array (
    'kode_wilayah' => 'WPWT000058',
    'nama_wilayah' => 'PASAR BUMIAYU, BREBES',
    'kode_cabang' => 'PWT',
  ),
  898 => 
  array (
    'kode_wilayah' => 'WPWT000059',
    'nama_wilayah' => 'KALIGONDANG, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  899 => 
  array (
    'kode_wilayah' => 'WPWT000060',
    'nama_wilayah' => 'PASIR, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  900 => 
  array (
    'kode_wilayah' => 'WPWT000061',
    'nama_wilayah' => 'PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  901 => 
  array (
    'kode_wilayah' => 'WPWT000062',
    'nama_wilayah' => 'PASAR LEGI, PARAKAN, TEMANGGUNG',
    'kode_cabang' => 'PWT',
  ),
  902 => 
  array (
    'kode_wilayah' => 'WPWT000063',
    'nama_wilayah' => 'KARANG KEMIRI',
    'kode_cabang' => 'PWT',
  ),
  903 => 
  array (
    'kode_wilayah' => 'WPWT000064',
    'nama_wilayah' => 'PASAR CERME, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  904 => 
  array (
    'kode_wilayah' => 'WPWT000065',
    'nama_wilayah' => 'PADAMARA, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  905 => 
  array (
    'kode_wilayah' => 'WPWT000066',
    'nama_wilayah' => 'SALAMERTA',
    'kode_cabang' => 'PWT',
  ),
  906 => 
  array (
    'kode_wilayah' => 'WPWT000067',
    'nama_wilayah' => 'KROYA',
    'kode_cabang' => 'PWT',
  ),
  907 => 
  array (
    'kode_wilayah' => 'WPWT000068',
    'nama_wilayah' => 'PASAR GROBOG, MAGELANG',
    'kode_cabang' => 'PWT',
  ),
  908 => 
  array (
    'kode_wilayah' => 'WPWT000069',
    'nama_wilayah' => 'BARAT PASAR MAJENANG',
    'kode_cabang' => 'PWT',
  ),
  909 => 
  array (
    'kode_wilayah' => 'WPWT000070',
    'nama_wilayah' => 'PURWOJATI',
    'kode_cabang' => 'PWT',
  ),
  910 => 
  array (
    'kode_wilayah' => 'WPWT000071',
    'nama_wilayah' => 'SIDAREJA, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  911 => 
  array (
    'kode_wilayah' => 'WPWT000072',
    'nama_wilayah' => 'KARANG ANYAR, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  912 => 
  array (
    'kode_wilayah' => 'WPWT000073',
    'nama_wilayah' => 'PETANAHAN, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  913 => 
  array (
    'kode_wilayah' => 'WPWT000074',
    'nama_wilayah' => 'PASAR GROPAK, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  914 => 
  array (
    'kode_wilayah' => 'WPWT000075',
    'nama_wilayah' => 'KARANGLEWAS, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  915 => 
  array (
    'kode_wilayah' => 'WPWT000076',
    'nama_wilayah' => 'KUTOARJO, PURWOREJO',
    'kode_cabang' => 'PWT',
  ),
  916 => 
  array (
    'kode_wilayah' => 'WPWT000077',
    'nama_wilayah' => 'KLAMPOK, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  917 => 
  array (
    'kode_wilayah' => 'WPWT000078',
    'nama_wilayah' => 'KURIPAN KIDUL, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  918 => 
  array (
    'kode_wilayah' => 'WPWT000079',
    'nama_wilayah' => 'PROLIMAN',
    'kode_cabang' => 'PWT',
  ),
  919 => 
  array (
    'kode_wilayah' => 'WPWT000080',
    'nama_wilayah' => 'SUSUKAN, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  920 => 
  array (
    'kode_wilayah' => 'WPWT000081',
    'nama_wilayah' => 'PREMBUN, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  921 => 
  array (
    'kode_wilayah' => 'WPWT000082',
    'nama_wilayah' => 'TELUK, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  922 => 
  array (
    'kode_wilayah' => 'WPWT000083',
    'nama_wilayah' => 'PASAR PKL, BUMIAYU',
    'kode_cabang' => 'PWT',
  ),
  923 => 
  array (
    'kode_wilayah' => 'WPWT000084',
    'nama_wilayah' => 'DATAR, SUMBANG',
    'kode_cabang' => 'PWT',
  ),
  924 => 
  array (
    'kode_wilayah' => 'WPWT000085',
    'nama_wilayah' => 'PEJOGOL, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  925 => 
  array (
    'kode_wilayah' => 'WPWT000086',
    'nama_wilayah' => 'MAOS, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  926 => 
  array (
    'kode_wilayah' => 'WPWT000087',
    'nama_wilayah' => 'TANJUNG, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  927 => 
  array (
    'kode_wilayah' => 'WPWT000088',
    'nama_wilayah' => 'PASAR KEPUTIHAN',
    'kode_cabang' => 'PWT',
  ),
  928 => 
  array (
    'kode_wilayah' => 'WPWT000089',
    'nama_wilayah' => 'KAWUNGANTEN, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  929 => 
  array (
    'kode_wilayah' => 'WPWT000090',
    'nama_wilayah' => 'KARANGMONCOL, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  930 => 
  array (
    'kode_wilayah' => 'WPWT000091',
    'nama_wilayah' => 'AJIBARANG, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  931 => 
  array (
    'kode_wilayah' => 'WPWT000092',
    'nama_wilayah' => 'MAGELANG',
    'kode_cabang' => 'PWT',
  ),
  932 => 
  array (
    'kode_wilayah' => 'WPWT000093',
    'nama_wilayah' => 'MAJENANG',
    'kode_cabang' => 'PWT',
  ),
  933 => 
  array (
    'kode_wilayah' => 'WPWT000094',
    'nama_wilayah' => 'GANDRUNGMANGU, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  934 => 
  array (
    'kode_wilayah' => 'WPWT000095',
    'nama_wilayah' => 'ADIPALA, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  935 => 
  array (
    'kode_wilayah' => 'WPWT000096',
    'nama_wilayah' => 'PURWASABA, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  936 => 
  array (
    'kode_wilayah' => 'WPWT000097',
    'nama_wilayah' => 'KEBANGGAN, SUMBANG',
    'kode_cabang' => 'PWT',
  ),
  937 => 
  array (
    'kode_wilayah' => 'WPWT000098',
    'nama_wilayah' => 'PATIKRAJA, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  938 => 
  array (
    'kode_wilayah' => 'WPWT000099',
    'nama_wilayah' => 'REJASARI, PURWOKERTO BARAT',
    'kode_cabang' => 'PWT',
  ),
  939 => 
  array (
    'kode_wilayah' => 'WPWT000100',
    'nama_wilayah' => 'JATILAWANG',
    'kode_cabang' => 'PWT',
  ),
  940 => 
  array (
    'kode_wilayah' => 'WPWT000101',
    'nama_wilayah' => 'KUTASARI, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  941 => 
  array (
    'kode_wilayah' => 'WPWT000102',
    'nama_wilayah' => 'KALISALAK, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  942 => 
  array (
    'kode_wilayah' => 'WPWT000103',
    'nama_wilayah' => 'BUKATEJA, PURBALINGGA',
    'kode_cabang' => 'PWT',
  ),
  943 => 
  array (
    'kode_wilayah' => 'WPWT000104',
    'nama_wilayah' => 'PASAR SITINGGIL, BANTARSARI',
    'kode_cabang' => 'PWT',
  ),
  944 => 
  array (
    'kode_wilayah' => 'WPWT000105',
    'nama_wilayah' => 'CIMANGGU, CILACAP',
    'kode_cabang' => 'PWT',
  ),
  945 => 
  array (
    'kode_wilayah' => 'WPWT000106',
    'nama_wilayah' => 'MERDEN. BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  946 => 
  array (
    'kode_wilayah' => 'WPWT000107',
    'nama_wilayah' => 'PURWONEGORO, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  947 => 
  array (
    'kode_wilayah' => 'WPWT000108',
    'nama_wilayah' => 'DEMANGSARI, KEBUMEN',
    'kode_cabang' => 'PWT',
  ),
  948 => 
  array (
    'kode_wilayah' => 'WPWT000109',
    'nama_wilayah' => 'PURWOREJO',
    'kode_cabang' => 'PWT',
  ),
  949 => 
  array (
    'kode_wilayah' => 'WPWT000110',
    'nama_wilayah' => 'RAKIT, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  950 => 
  array (
    'kode_wilayah' => 'WPWT000111',
    'nama_wilayah' => 'PARAKAN, TEMANGGUNG',
    'kode_cabang' => 'PWT',
  ),
  951 => 
  array (
    'kode_wilayah' => 'WPWT000112',
    'nama_wilayah' => 'GUMELEM, BANJARNEGARA',
    'kode_cabang' => 'PWT',
  ),
  952 => 
  array (
    'kode_wilayah' => 'WPWT000113',
    'nama_wilayah' => 'BANARAN,, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  953 => 
  array (
    'kode_wilayah' => 'WPWT000114',
    'nama_wilayah' => 'MERSI, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  954 => 
  array (
    'kode_wilayah' => 'WPWT000115',
    'nama_wilayah' => 'KEBOCORAN, PURWOKERTO',
    'kode_cabang' => 'PWT',
  ),
  955 => 
  array (
    'kode_wilayah' => 'WPWT000116',
    'nama_wilayah' => 'KALITAPEN, PURWOJATI',
    'kode_cabang' => 'PWT',
  ),
  956 => 
  array (
    'kode_wilayah' => 'WPWT000117',
    'nama_wilayah' => 'SUMBANG, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  957 => 
  array (
    'kode_wilayah' => 'WPWT000118',
    'nama_wilayah' => 'TAMBAK, BANYUMAS',
    'kode_cabang' => 'PWT',
  ),
  958 => 
  array (
    'kode_wilayah' => 'WPWT000119',
    'nama_wilayah' => 'CINYAWANG',
    'kode_cabang' => 'PWT',
  ),
  959 => 
  array (
    'kode_wilayah' => 'WPWT000120',
    'nama_wilayah' => 'JATISAWIT, BUMIAYU',
    'kode_cabang' => 'PWT',
  ),
  960 => 
  array (
    'kode_wilayah' => 'WSBY000001',
    'nama_wilayah' => 'TAMAN',
    'kode_cabang' => 'SBY',
  ),
  961 => 
  array (
    'kode_wilayah' => 'WSBY000002',
    'nama_wilayah' => 'SURABAYA',
    'kode_cabang' => 'SBY',
  ),
  962 => 
  array (
    'kode_wilayah' => 'WSBY000003',
    'nama_wilayah' => 'MALANG',
    'kode_cabang' => 'SBY',
  ),
  963 => 
  array (
    'kode_wilayah' => 'WSBY000004',
    'nama_wilayah' => 'LARANGAN',
    'kode_cabang' => 'SBY',
  ),
  964 => 
  array (
    'kode_wilayah' => 'WSBY000005',
    'nama_wilayah' => 'SEPANJANG',
    'kode_cabang' => 'SBY',
  ),
  965 => 
  array (
    'kode_wilayah' => 'WSBY000006',
    'nama_wilayah' => 'SUKODONO',
    'kode_cabang' => 'SBY',
  ),
  966 => 
  array (
    'kode_wilayah' => 'WSBY000007',
    'nama_wilayah' => 'KRIAN',
    'kode_cabang' => 'SBY',
  ),
  967 => 
  array (
    'kode_wilayah' => 'WSBY000008',
    'nama_wilayah' => 'BALONGPANGGANG',
    'kode_cabang' => 'SBY',
  ),
  968 => 
  array (
    'kode_wilayah' => 'WSBY000009',
    'nama_wilayah' => 'BENOWO',
    'kode_cabang' => 'SBY',
  ),
  969 => 
  array (
    'kode_wilayah' => 'WSBY000010',
    'nama_wilayah' => 'PORONG',
    'kode_cabang' => 'SBY',
  ),
  970 => 
  array (
    'kode_wilayah' => 'WSBY000011',
    'nama_wilayah' => 'KREMBUNG',
    'kode_cabang' => 'SBY',
  ),
  971 => 
  array (
    'kode_wilayah' => 'WSBY000012',
    'nama_wilayah' => 'GEMPOL',
    'kode_cabang' => 'SBY',
  ),
  972 => 
  array (
    'kode_wilayah' => 'WSBY000013',
    'nama_wilayah' => 'PANDAAN',
    'kode_cabang' => 'SBY',
  ),
  973 => 
  array (
    'kode_wilayah' => 'WSBY000014',
    'nama_wilayah' => 'PAING RUNGKUT',
    'kode_cabang' => 'SBY',
  ),
  974 => 
  array (
    'kode_wilayah' => 'WSBY000015',
    'nama_wilayah' => 'SOPONYONO RUNGKUT',
    'kode_cabang' => 'SBY',
  ),
  975 => 
  array (
    'kode_wilayah' => 'WSBY000016',
    'nama_wilayah' => 'GEDANGAN',
    'kode_cabang' => 'SBY',
  ),
  976 => 
  array (
    'kode_wilayah' => 'WSBY000017',
    'nama_wilayah' => 'BETRO',
    'kode_cabang' => 'SBY',
  ),
  977 => 
  array (
    'kode_wilayah' => 'WSBY000018',
    'nama_wilayah' => 'PRAMBON',
    'kode_cabang' => 'SBY',
  ),
  978 => 
  array (
    'kode_wilayah' => 'WSBY000019',
    'nama_wilayah' => 'TULANGAN',
    'kode_cabang' => 'SBY',
  ),
  979 => 
  array (
    'kode_wilayah' => 'WSBY000020',
    'nama_wilayah' => 'SUKO SIDOARJO',
    'kode_cabang' => 'SBY',
  ),
  980 => 
  array (
    'kode_wilayah' => 'WSBY000021',
    'nama_wilayah' => 'SEDATI',
    'kode_cabang' => 'SBY',
  ),
  981 => 
  array (
    'kode_wilayah' => 'WSBY000022',
    'nama_wilayah' => 'WARU',
    'kode_cabang' => 'SBY',
  ),
  982 => 
  array (
    'kode_wilayah' => 'WSBY000023',
    'nama_wilayah' => 'RUNGKUT',
    'kode_cabang' => 'SBY',
  ),
  983 => 
  array (
    'kode_wilayah' => 'WSBY000024',
    'nama_wilayah' => 'SIMO',
    'kode_cabang' => 'SBY',
  ),
  984 => 
  array (
    'kode_wilayah' => 'WSBY000025',
    'nama_wilayah' => 'SIMO GUNUNG',
    'kode_cabang' => 'SBY',
  ),
  985 => 
  array (
    'kode_wilayah' => 'WSBY000026',
    'nama_wilayah' => 'KEDAMEAN',
    'kode_cabang' => 'SBY',
  ),
  986 => 
  array (
    'kode_wilayah' => 'WSBY000027',
    'nama_wilayah' => 'SEPANDE',
    'kode_cabang' => 'SBY',
  ),
  987 => 
  array (
    'kode_wilayah' => 'WSBY000028',
    'nama_wilayah' => 'LAMONGAN',
    'kode_cabang' => 'SBY',
  ),
  988 => 
  array (
    'kode_wilayah' => 'WSBY000029',
    'nama_wilayah' => 'DRIYOREJO',
    'kode_cabang' => 'SBY',
  ),
  989 => 
  array (
    'kode_wilayah' => 'WSBY000030',
    'nama_wilayah' => 'CANDI',
    'kode_cabang' => 'SBY',
  ),
  990 => 
  array (
    'kode_wilayah' => 'WSBY000031',
    'nama_wilayah' => 'PABEAN',
    'kode_cabang' => 'SBY',
  ),
  991 => 
  array (
    'kode_wilayah' => 'WSBY000032',
    'nama_wilayah' => 'DUDUK SAMPEYAN',
    'kode_cabang' => 'SBY',
  ),
  992 => 
  array (
    'kode_wilayah' => 'WSBY000033',
    'nama_wilayah' => 'MENGANTI',
    'kode_cabang' => 'SBY',
  ),
  993 => 
  array (
    'kode_wilayah' => 'WSBY000034',
    'nama_wilayah' => 'MOJOKERTO',
    'kode_cabang' => 'SBY',
  ),
  994 => 
  array (
    'kode_wilayah' => 'WSBY000035',
    'nama_wilayah' => 'KEDIRI',
    'kode_cabang' => 'SBY',
  ),
  995 => 
  array (
    'kode_wilayah' => 'WSBY000036',
    'nama_wilayah' => 'TULUNGAGUNG',
    'kode_cabang' => 'SBY',
  ),
  996 => 
  array (
    'kode_wilayah' => 'WSBY000037',
    'nama_wilayah' => 'GRESIK',
    'kode_cabang' => 'SBY',
  ),
  997 => 
  array (
    'kode_wilayah' => 'WSBY000038',
    'nama_wilayah' => 'BLITAR',
    'kode_cabang' => 'SBY',
  ),
  998 => 
  array (
    'kode_wilayah' => 'WSBY000039',
    'nama_wilayah' => 'SUMENEP',
    'kode_cabang' => 'SBY',
  ),
  999 => 
  array (
    'kode_wilayah' => 'WSBY000040',
    'nama_wilayah' => 'PAMEKASAN',
    'kode_cabang' => 'SBY',
  ),
  1000 => 
  array (
    'kode_wilayah' => 'WSBY000041',
    'nama_wilayah' => 'SIDOARJO',
    'kode_cabang' => 'SBY',
  ),
  1001 => 
  array (
    'kode_wilayah' => 'WSBY000042',
    'nama_wilayah' => 'AMBON',
    'kode_cabang' => 'SBY',
  ),
  1002 => 
  array (
    'kode_wilayah' => 'WSBY000043',
    'nama_wilayah' => 'JEMBER',
    'kode_cabang' => 'SBY',
  ),
  1003 => 
  array (
    'kode_wilayah' => 'WSBY000044',
    'nama_wilayah' => 'SEMEMI',
    'kode_cabang' => 'SBY',
  ),
  1004 => 
  array (
    'kode_wilayah' => 'WSBY000045',
    'nama_wilayah' => 'MADURA',
    'kode_cabang' => 'SBY',
  ),
  1005 => 
  array (
    'kode_wilayah' => 'WSBY000046',
    'nama_wilayah' => 'MOJOSARI',
    'kode_cabang' => 'SBY',
  ),
  1006 => 
  array (
    'kode_wilayah' => 'WSBY000047',
    'nama_wilayah' => 'BLURU KIDUL',
    'kode_cabang' => 'SBY',
  ),
  1007 => 
  array (
    'kode_wilayah' => 'WSBY000048',
    'nama_wilayah' => 'TROPODO',
    'kode_cabang' => 'SBY',
  ),
  1008 => 
  array (
    'kode_wilayah' => 'WSBY000049',
    'nama_wilayah' => 'BANYUWANGI',
    'kode_cabang' => 'SBY',
  ),
  1009 => 
  array (
    'kode_wilayah' => 'WSBY000050',
    'nama_wilayah' => 'MATARAM',
    'kode_cabang' => 'SBY',
  ),
  1010 => 
  array (
    'kode_wilayah' => 'WSBY000051',
    'nama_wilayah' => 'NGANJUK',
    'kode_cabang' => 'SBY',
  ),
  1011 => 
  array (
    'kode_wilayah' => 'WSBY000052',
    'nama_wilayah' => 'PORONG',
    'kode_cabang' => 'SBY',
  ),
  1012 => 
  array (
    'kode_wilayah' => 'WSBY000053',
    'nama_wilayah' => 'GEMPOL',
    'kode_cabang' => 'SBY',
  ),
  1013 => 
  array (
    'kode_wilayah' => 'WSBY000054',
    'nama_wilayah' => 'WADUNG ASRI',
    'kode_cabang' => 'SBY',
  ),
  1014 => 
  array (
    'kode_wilayah' => 'WSBY000055',
    'nama_wilayah' => 'MADIUN',
    'kode_cabang' => 'SBY',
  ),
  1015 => 
  array (
    'kode_wilayah' => 'WSBY000056',
    'nama_wilayah' => 'WONOAYU',
    'kode_cabang' => 'SBY',
  ),
  1016 => 
  array (
    'kode_wilayah' => 'WSBY000057',
    'nama_wilayah' => 'KARANGBONG',
    'kode_cabang' => 'SBY',
  ),
  1017 => 
  array (
    'kode_wilayah' => 'WSBY000058',
    'nama_wilayah' => 'MAKASAR',
    'kode_cabang' => 'SBY',
  ),
  1018 => 
  array (
    'kode_wilayah' => 'WSBY000059',
    'nama_wilayah' => 'DTC SURABAYA',
    'kode_cabang' => 'SBY',
  ),
  1019 => 
  array (
    'kode_wilayah' => 'WSBY000060',
    'nama_wilayah' => 'MANUKAN',
    'kode_cabang' => 'SBY',
  ),
  1020 => 
  array (
    'kode_wilayah' => 'WSBY000061',
    'nama_wilayah' => 'PUCANG ANOM',
    'kode_cabang' => 'SBY',
  ),
  1021 => 
  array (
    'kode_wilayah' => 'WSBY000062',
    'nama_wilayah' => 'PACAR KELING',
    'kode_cabang' => 'SBY',
  ),
  1022 => 
  array (
    'kode_wilayah' => 'WSBY000063',
    'nama_wilayah' => 'TANGGULANGIN',
    'kode_cabang' => 'SBY',
  ),
  1023 => 
  array (
    'kode_wilayah' => 'WSBY000064',
    'nama_wilayah' => 'BALI',
    'kode_cabang' => 'SBY',
  ),
  1024 => 
  array (
    'kode_wilayah' => 'WSBY000065',
    'nama_wilayah' => 'CERME',
    'kode_cabang' => 'SBY',
  ),
  1025 => 
  array (
    'kode_wilayah' => 'WSBY000066',
    'nama_wilayah' => 'DUKUH KUPANG',
    'kode_cabang' => 'SBY',
  ),
  1026 => 
  array (
    'kode_wilayah' => 'WSBY000067',
    'nama_wilayah' => 'PROBOLINGGO',
    'kode_cabang' => 'SBY',
  ),
  1027 => 
  array (
    'kode_wilayah' => 'WSBY000068',
    'nama_wilayah' => 'SULAWESI',
    'kode_cabang' => 'SBY',
  ),
  1028 => 
  array (
    'kode_wilayah' => 'WSBY000069',
    'nama_wilayah' => 'BOJONEGORO',
    'kode_cabang' => 'SBY',
  ),
  1029 => 
  array (
    'kode_wilayah' => 'WSBY000070',
    'nama_wilayah' => 'BALIKPAPAN',
    'kode_cabang' => 'SBY',
  ),
  1030 => 
  array (
    'kode_wilayah' => 'WSBY000071',
    'nama_wilayah' => 'PASURUAN',
    'kode_cabang' => 'SBY',
  ),
  1031 => 
  array (
    'kode_wilayah' => 'WSBY000072',
    'nama_wilayah' => 'JOMBANG',
    'kode_cabang' => 'SBY',
  ),
  1032 => 
  array (
    'kode_wilayah' => 'WSBY000073',
    'nama_wilayah' => 'TERNATE',
    'kode_cabang' => 'SBY',
  ),
  1033 => 
  array (
    'kode_wilayah' => 'WSBY000074',
    'nama_wilayah' => 'BONDOWOSO',
    'kode_cabang' => 'SBY',
  ),
  1034 => 
  array (
    'kode_wilayah' => 'WSBY000075',
    'nama_wilayah' => 'NGAWI',
    'kode_cabang' => 'SBY',
  ),
  1035 => 
  array (
    'kode_wilayah' => 'WSBY000076',
    'nama_wilayah' => 'LUMAJANG',
    'kode_cabang' => 'SBY',
  ),
  1036 => 
  array (
    'kode_wilayah' => 'WSBY000077',
    'nama_wilayah' => 'JEMBER',
    'kode_cabang' => 'SBY',
  ),
  1037 => 
  array (
    'kode_wilayah' => 'WSKB000001',
    'nama_wilayah' => 'PASAR CISAAT',
    'kode_cabang' => 'SKB',
  ),
  1038 => 
  array (
    'kode_wilayah' => 'WSKB000002',
    'nama_wilayah' => 'PASAR CICURUG',
    'kode_cabang' => 'SKB',
  ),
  1039 => 
  array (
    'kode_wilayah' => 'WSKB000003',
    'nama_wilayah' => 'PASAR PARUNGKUDA',
    'kode_cabang' => 'SKB',
  ),
  1040 => 
  array (
    'kode_wilayah' => 'WSKB000004',
    'nama_wilayah' => 'PASAR CIBADAK',
    'kode_cabang' => 'SKB',
  ),
  1041 => 
  array (
    'kode_wilayah' => 'WSKB000005',
    'nama_wilayah' => 'CIANJUR SELATAN',
    'kode_cabang' => 'SKB',
  ),
  1042 => 
  array (
    'kode_wilayah' => 'WSKB000006',
    'nama_wilayah' => 'PASAR PELITA',
    'kode_cabang' => 'SKB',
  ),
  1043 => 
  array (
    'kode_wilayah' => 'WSKB000007',
    'nama_wilayah' => 'PASAR GUDANG',
    'kode_cabang' => 'SKB',
  ),
  1044 => 
  array (
    'kode_wilayah' => 'WSKB000008',
    'nama_wilayah' => 'PELABUHAN RATU',
    'kode_cabang' => 'SKB',
  ),
  1045 => 
  array (
    'kode_wilayah' => 'WSKB000009',
    'nama_wilayah' => 'PANGLESERAN',
    'kode_cabang' => 'SKB',
  ),
  1046 => 
  array (
    'kode_wilayah' => 'WSKB000010',
    'nama_wilayah' => 'CIKALONG',
    'kode_cabang' => 'SKB',
  ),
  1047 => 
  array (
    'kode_wilayah' => 'WSKB000011',
    'nama_wilayah' => 'CIPANAS',
    'kode_cabang' => 'SKB',
  ),
  1048 => 
  array (
    'kode_wilayah' => 'WSKB000012',
    'nama_wilayah' => 'TESPONG',
    'kode_cabang' => 'SKB',
  ),
  1049 => 
  array (
    'kode_wilayah' => 'WSKB000013',
    'nama_wilayah' => 'KARANG TENGAH',
    'kode_cabang' => 'SKB',
  ),
  1050 => 
  array (
    'kode_wilayah' => 'WSKB000014',
    'nama_wilayah' => 'LELES',
    'kode_cabang' => 'SKB',
  ),
  1051 => 
  array (
    'kode_wilayah' => 'WSKB000015',
    'nama_wilayah' => 'CIBEBER',
    'kode_cabang' => 'SKB',
  ),
  1052 => 
  array (
    'kode_wilayah' => 'WSKB000016',
    'nama_wilayah' => 'BAYAH',
    'kode_cabang' => 'SKB',
  ),
  1053 => 
  array (
    'kode_wilayah' => 'WSKB000017',
    'nama_wilayah' => 'CIRANJANG',
    'kode_cabang' => 'SKB',
  ),
  1054 => 
  array (
    'kode_wilayah' => 'WSKB000018',
    'nama_wilayah' => 'LETTU BAKRI',
    'kode_cabang' => 'SKB',
  ),
  1055 => 
  array (
    'kode_wilayah' => 'WSKB000019',
    'nama_wilayah' => 'PASAR RAMAYANA',
    'kode_cabang' => 'SKB',
  ),
  1056 => 
  array (
    'kode_wilayah' => 'WSKB000020',
    'nama_wilayah' => 'PASAR INDUK',
    'kode_cabang' => 'SKB',
  ),
  1057 => 
  array (
    'kode_wilayah' => 'WSKB000021',
    'nama_wilayah' => 'CIKUKULU',
    'kode_cabang' => 'SKB',
  ),
  1058 => 
  array (
    'kode_wilayah' => 'WSKB000022',
    'nama_wilayah' => 'CIGOMBONG',
    'kode_cabang' => 'SKB',
  ),
  1059 => 
  array (
    'kode_wilayah' => 'WSKB000023',
    'nama_wilayah' => 'PASEKON',
    'kode_cabang' => 'SKB',
  ),
  1060 => 
  array (
    'kode_wilayah' => 'WSKB000024',
    'nama_wilayah' => 'PASAR SAGARANTEN',
    'kode_cabang' => 'SKB',
  ),
  1061 => 
  array (
    'kode_wilayah' => 'WSKB000025',
    'nama_wilayah' => 'SURADE',
    'kode_cabang' => 'SKB',
  ),
  1062 => 
  array (
    'kode_wilayah' => 'WSKB000026',
    'nama_wilayah' => 'WARUNGKONDANG',
    'kode_cabang' => 'SKB',
  ),
  1063 => 
  array (
    'kode_wilayah' => 'WSKB000027',
    'nama_wilayah' => 'KALAPA NUNGGAL',
    'kode_cabang' => 'SKB',
  ),
  1064 => 
  array (
    'kode_wilayah' => 'WSKB000028',
    'nama_wilayah' => 'CIKEMBANG',
    'kode_cabang' => 'SKB',
  ),
  1065 => 
  array (
    'kode_wilayah' => 'WSKB000029',
    'nama_wilayah' => 'GEKBRONG',
    'kode_cabang' => 'SKB',
  ),
  1066 => 
  array (
    'kode_wilayah' => 'WSKB000030',
    'nama_wilayah' => 'KARANG TENGAH CIANJUR',
    'kode_cabang' => 'SKB',
  ),
  1067 => 
  array (
    'kode_wilayah' => 'WSKB000031',
    'nama_wilayah' => 'NYALINDUNG',
    'kode_cabang' => 'SKB',
  ),
  1068 => 
  array (
    'kode_wilayah' => 'WSKB000032',
    'nama_wilayah' => 'PASUNDAN',
    'kode_cabang' => 'SKB',
  ),
  1069 => 
  array (
    'kode_wilayah' => 'WSKB000033',
    'nama_wilayah' => 'SUKARAJA',
    'kode_cabang' => 'SKB',
  ),
  1070 => 
  array (
    'kode_wilayah' => 'WSKB000034',
    'nama_wilayah' => 'CILAKU',
    'kode_cabang' => 'SKB',
  ),
  1071 => 
  array (
    'kode_wilayah' => 'WSKB000035',
    'nama_wilayah' => 'GEGERBITUNG',
    'kode_cabang' => 'SKB',
  ),
  1072 => 
  array (
    'kode_wilayah' => 'WSKB000036',
    'nama_wilayah' => 'CIGOMBONG WARUNGKIARA',
    'kode_cabang' => 'SKB',
  ),
  1073 => 
  array (
    'kode_wilayah' => 'WSKB000037',
    'nama_wilayah' => 'CIANJUR KOTA',
    'kode_cabang' => 'SKB',
  ),
  1074 => 
  array (
    'kode_wilayah' => 'WSKB000038',
    'nama_wilayah' => 'CIKIDANG',
    'kode_cabang' => 'SKB',
  ),
  1075 => 
  array (
    'kode_wilayah' => 'WSKB000039',
    'nama_wilayah' => 'CIKELAT',
    'kode_cabang' => 'SKB',
  ),
  1076 => 
  array (
    'kode_wilayah' => 'WSKB000040',
    'nama_wilayah' => 'KANTOR',
    'kode_cabang' => 'SKB',
  ),
  1077 => 
  array (
    'kode_wilayah' => 'WSKB000041',
    'nama_wilayah' => 'BAROS',
    'kode_cabang' => 'SKB',
  ),
  1078 => 
  array (
    'kode_wilayah' => 'WSKB000042',
    'nama_wilayah' => 'Parakansalak',
    'kode_cabang' => 'SKB',
  ),
  1079 => 
  array (
    'kode_wilayah' => 'WSKB000043',
    'nama_wilayah' => 'RAJAMANDALA',
    'kode_cabang' => 'SKB',
  ),
  1080 => 
  array (
    'kode_wilayah' => 'WSKB000044',
    'nama_wilayah' => 'JONGGOL',
    'kode_cabang' => 'SKB',
  ),
  1081 => 
  array (
    'kode_wilayah' => 'WSKB000045',
    'nama_wilayah' => 'MANGUN KERTA',
    'kode_cabang' => 'SKB',
  ),
  1082 => 
  array (
    'kode_wilayah' => 'WSKB000046',
    'nama_wilayah' => 'BOJONG PICUNG',
    'kode_cabang' => 'SKB',
  ),
  1083 => 
  array (
    'kode_wilayah' => 'WSKB000047',
    'nama_wilayah' => 'SUKALUYU INKOPAD',
    'kode_cabang' => 'SKB',
  ),
  1084 => 
  array (
    'kode_wilayah' => 'WSKB000048',
    'nama_wilayah' => 'CILILIN',
    'kode_cabang' => 'SKB',
  ),
  1085 => 
  array (
    'kode_wilayah' => 'WSKB000049',
    'nama_wilayah' => 'CIPEUYEUM',
    'kode_cabang' => 'SKB',
  ),
  1086 => 
  array (
    'kode_wilayah' => 'WSKB000050',
    'nama_wilayah' => 'SAGULING',
    'kode_cabang' => 'SKB',
  ),
  1087 => 
  array (
    'kode_wilayah' => 'WSKB000051',
    'nama_wilayah' => 'PASAR GSP',
    'kode_cabang' => 'SKB',
  ),
  1088 => 
  array (
    'kode_wilayah' => 'WSKB000052',
    'nama_wilayah' => 'NAGRAK CARINGIN CIANJUR',
    'kode_cabang' => 'SKB',
  ),
  1089 => 
  array (
    'kode_wilayah' => 'WSKB000053',
    'nama_wilayah' => 'BOMERO',
    'kode_cabang' => 'SKB',
  ),
  1090 => 
  array (
    'kode_wilayah' => 'WSKB000054',
    'nama_wilayah' => 'KADUPANDAK CIJATI CITAMBUR',
    'kode_cabang' => 'SKB',
  ),
  1091 => 
  array (
    'kode_wilayah' => 'WSMR000001',
    'nama_wilayah' => 'BOJA',
    'kode_cabang' => 'SMR',
  ),
  1092 => 
  array (
    'kode_wilayah' => 'WSMR000002',
    'nama_wilayah' => 'UNGARAN',
    'kode_cabang' => 'SMR',
  ),
  1093 => 
  array (
    'kode_wilayah' => 'WSMR000003',
    'nama_wilayah' => 'AMBARAWA',
    'kode_cabang' => 'SMR',
  ),
  1094 => 
  array (
    'kode_wilayah' => 'WSMR000004',
    'nama_wilayah' => 'WONOSALAM',
    'kode_cabang' => 'SMR',
  ),
  1095 => 
  array (
    'kode_wilayah' => 'WSMR000005',
    'nama_wilayah' => 'PEGANDON',
    'kode_cabang' => 'SMR',
  ),
  1096 => 
  array (
    'kode_wilayah' => 'WSMR000006',
    'nama_wilayah' => 'MRANGGEN',
    'kode_cabang' => 'SMR',
  ),
  1097 => 
  array (
    'kode_wilayah' => 'WSMR000007',
    'nama_wilayah' => 'SEMARANG',
    'kode_cabang' => 'SMR',
  ),
  1098 => 
  array (
    'kode_wilayah' => 'WSMR000008',
    'nama_wilayah' => 'PATI',
    'kode_cabang' => 'SMR',
  ),
  1099 => 
  array (
    'kode_wilayah' => 'WSMR000009',
    'nama_wilayah' => 'KUDUS',
    'kode_cabang' => 'SMR',
  ),
  1100 => 
  array (
    'kode_wilayah' => 'WSMR000010',
    'nama_wilayah' => 'REMBANG',
    'kode_cabang' => 'SMR',
  ),
  1101 => 
  array (
    'kode_wilayah' => 'WSMR000011',
    'nama_wilayah' => 'KENDAL',
    'kode_cabang' => 'SMR',
  ),
  1102 => 
  array (
    'kode_wilayah' => 'WSMR000012',
    'nama_wilayah' => 'AMPEL',
    'kode_cabang' => 'SMR',
  ),
  1103 => 
  array (
    'kode_wilayah' => 'WSMR000013',
    'nama_wilayah' => 'SALATIGA',
    'kode_cabang' => 'SMR',
  ),
  1104 => 
  array (
    'kode_wilayah' => 'WSMR000014',
    'nama_wilayah' => 'GROBOGAN',
    'kode_cabang' => 'SMR',
  ),
  1105 => 
  array (
    'kode_wilayah' => 'WSMR000015',
    'nama_wilayah' => 'PURWODADI',
    'kode_cabang' => 'SMR',
  ),
  1106 => 
  array (
    'kode_wilayah' => 'WSMR000016',
    'nama_wilayah' => 'BLORA',
    'kode_cabang' => 'SMR',
  ),
  1107 => 
  array (
    'kode_wilayah' => 'WSMR000017',
    'nama_wilayah' => 'CEPU',
    'kode_cabang' => 'SMR',
  ),
  1108 => 
  array (
    'kode_wilayah' => 'WSMR000018',
    'nama_wilayah' => 'UNGARAN',
    'kode_cabang' => 'SMR',
  ),
  1109 => 
  array (
    'kode_wilayah' => 'WSMR000019',
    'nama_wilayah' => 'AMBARAWA',
    'kode_cabang' => 'SMR',
  ),
  1110 => 
  array (
    'kode_wilayah' => 'WSMR000020',
    'nama_wilayah' => 'JEPARA',
    'kode_cabang' => 'SMR',
  ),
  1111 => 
  array (
    'kode_wilayah' => 'WSMR000021',
    'nama_wilayah' => 'DEMAK',
    'kode_cabang' => 'SMR',
  ),
  1112 => 
  array (
    'kode_wilayah' => 'WTGL000001',
    'nama_wilayah' => 'JATISAWIT',
    'kode_cabang' => 'TGL',
  ),
  1113 => 
  array (
    'kode_wilayah' => 'WTGL000002',
    'nama_wilayah' => 'BUMIAYU',
    'kode_cabang' => 'TGL',
  ),
  1114 => 
  array (
    'kode_wilayah' => 'WTGL000003',
    'nama_wilayah' => 'PETARUKAN',
    'kode_cabang' => 'TGL',
  ),
  1115 => 
  array (
    'kode_wilayah' => 'WTGL000004',
    'nama_wilayah' => 'PASAR BANDUNG',
    'kode_cabang' => 'TGL',
  ),
  1116 => 
  array (
    'kode_wilayah' => 'WTGL000005',
    'nama_wilayah' => 'TEGAL',
    'kode_cabang' => 'TGL',
  ),
  1117 => 
  array (
    'kode_wilayah' => 'WTGL000006',
    'nama_wilayah' => 'BREBES',
    'kode_cabang' => 'TGL',
  ),
  1118 => 
  array (
    'kode_wilayah' => 'WTGL000007',
    'nama_wilayah' => 'SLAWI',
    'kode_cabang' => 'TGL',
  ),
  1119 => 
  array (
    'kode_wilayah' => 'WTGL000008',
    'nama_wilayah' => 'BEJI',
    'kode_cabang' => 'TGL',
  ),
  1120 => 
  array (
    'kode_wilayah' => 'WTGL000009',
    'nama_wilayah' => 'BATANG',
    'kode_cabang' => 'TGL',
  ),
  1121 => 
  array (
    'kode_wilayah' => 'WTGL000010',
    'nama_wilayah' => 'PEKALONGAN',
    'kode_cabang' => 'TGL',
  ),
  1122 => 
  array (
    'kode_wilayah' => 'WTGL000011',
    'nama_wilayah' => 'PEMALANG',
    'kode_cabang' => 'TGL',
  ),
  1123 => 
  array (
    'kode_wilayah' => 'WTGL000012',
    'nama_wilayah' => 'KOTA TEGAL',
    'kode_cabang' => 'TGL',
  ),
  1124 => 
  array (
    'kode_wilayah' => 'WTGL000013',
    'nama_wilayah' => 'KOTA PEMALANG',
    'kode_cabang' => 'TGL',
  ),
  1125 => 
  array (
    'kode_wilayah' => 'WTGL000014',
    'nama_wilayah' => 'kuningan',
    'kode_cabang' => 'TGL',
  ),
  1126 => 
  array (
    'kode_wilayah' => 'WTGL000015',
    'nama_wilayah' => 'pasar kuningan',
    'kode_cabang' => 'TGL',
  ),
  1127 => 
  array (
    'kode_wilayah' => 'WTGL000016',
    'nama_wilayah' => 'PASAR WELERI',
    'kode_cabang' => 'TGL',
  ),
  1128 => 
  array (
    'kode_wilayah' => 'WTGL000017',
    'nama_wilayah' => 'WELERI',
    'kode_cabang' => 'TGL',
  ),
  1129 => 
  array (
    'kode_wilayah' => 'WTGL000018',
    'nama_wilayah' => 'PASAR PELUTAN',
    'kode_cabang' => 'TGL',
  ),
  1130 => 
  array (
    'kode_wilayah' => 'WTGL000019',
    'nama_wilayah' => 'BOJONG BATA',
    'kode_cabang' => 'TGL',
  ),
  1131 => 
  array (
    'kode_wilayah' => 'WTGL000020',
    'nama_wilayah' => 'BANJARNAGARA',
    'kode_cabang' => 'TGL',
  ),
  1132 => 
  array (
    'kode_wilayah' => 'WTGL000021',
    'nama_wilayah' => 'PASAR LEBAKSIU',
    'kode_cabang' => 'TGL',
  ),
  1133 => 
  array (
    'kode_wilayah' => 'WTGL000022',
    'nama_wilayah' => 'CIWARINGIN',
    'kode_cabang' => 'TGL',
  ),
  1134 => 
  array (
    'kode_wilayah' => 'WTGL000023',
    'nama_wilayah' => 'PS.PESAYANGAN',
    'kode_cabang' => 'TGL',
  ),
  1135 => 
  array (
    'kode_wilayah' => 'WTGL000024',
    'nama_wilayah' => 'PS.PEPEDAN',
    'kode_cabang' => 'TGL',
  ),
  1136 => 
  array (
    'kode_wilayah' => 'WTGL000025',
    'nama_wilayah' => 'MINDAKA',
    'kode_cabang' => 'TGL',
  ),
  1137 => 
  array (
    'kode_wilayah' => 'WTGL000026',
    'nama_wilayah' => 'KEMANTRAN',
    'kode_cabang' => 'TGL',
  ),
  1138 => 
  array (
    'kode_wilayah' => 'WTGL000027',
    'nama_wilayah' => 'PS.PANGKAH',
    'kode_cabang' => 'TGL',
  ),
  1139 => 
  array (
    'kode_wilayah' => 'WTGL000028',
    'nama_wilayah' => 'PASAR KEPUH',
    'kode_cabang' => 'TGL',
  ),
  1140 => 
  array (
    'kode_wilayah' => 'WTGL000029',
    'nama_wilayah' => 'CIREBON',
    'kode_cabang' => 'TGL',
  ),
  1141 => 
  array (
    'kode_wilayah' => 'WTGL000030',
    'nama_wilayah' => 'PASAR KRAMAT - CIREBON',
    'kode_cabang' => 'TGL',
  ),
  1142 => 
  array (
    'kode_wilayah' => 'WTGL000031',
    'nama_wilayah' => 'PASAR KANOMAN - CIREBON',
    'kode_cabang' => 'TGL',
  ),
  1143 => 
  array (
    'kode_wilayah' => 'WTGL000032',
    'nama_wilayah' => 'PASAR PLUMBON - CIREBON',
    'kode_cabang' => 'TGL',
  ),
  1144 => 
  array (
    'kode_wilayah' => 'WTGL000033',
    'nama_wilayah' => 'PS.MOGA-PEMALANG',
    'kode_cabang' => 'TGL',
  ),
  1145 => 
  array (
    'kode_wilayah' => 'WTGL000034',
    'nama_wilayah' => 'BANJARAN-KAB.TEGAL',
    'kode_cabang' => 'TGL',
  ),
  1146 => 
  array (
    'kode_wilayah' => 'WTGL000035',
    'nama_wilayah' => 'BATU AGUNG - PEMALANG',
    'kode_cabang' => 'TGL',
  ),
  1147 => 
  array (
    'kode_wilayah' => 'WTGL000036',
    'nama_wilayah' => 'RANDU DONGKAL - PEMALANG',
    'kode_cabang' => 'TGL',
  ),
  1148 => 
  array (
    'kode_wilayah' => 'WTGL000037',
    'nama_wilayah' => 'PS.RANDU DONGKAL-PEMALANG',
    'kode_cabang' => 'TGL',
  ),
  1149 => 
  array (
    'kode_wilayah' => 'WTGL000038',
    'nama_wilayah' => 'BULAKAMBA',
    'kode_cabang' => 'TGL',
  ),
  1150 => 
  array (
    'kode_wilayah' => 'WTGL000039',
    'nama_wilayah' => 'TANJUNG',
    'kode_cabang' => 'TGL',
  ),
  1151 => 
  array (
    'kode_wilayah' => 'WTGL000040',
    'nama_wilayah' => 'TAMBAK REJO',
    'kode_cabang' => 'TGL',
  ),
  1152 => 
  array (
    'kode_wilayah' => 'WTGL000041',
    'nama_wilayah' => 'WIRADESA',
    'kode_cabang' => 'TGL',
  ),
  1153 => 
  array (
    'kode_wilayah' => 'WTGL000042',
    'nama_wilayah' => 'BANJAR HARJO',
    'kode_cabang' => 'TGL',
  ),
  1154 => 
  array (
    'kode_wilayah' => 'WTGL000043',
    'nama_wilayah' => 'ULUJAMI',
    'kode_cabang' => 'TGL',
  ),
  1155 => 
  array (
    'kode_wilayah' => 'WTGL000044',
    'nama_wilayah' => 'KERSANA',
    'kode_cabang' => 'TGL',
  ),
  1156 => 
  array (
    'kode_wilayah' => 'WTGL000045',
    'nama_wilayah' => 'BANJAR MULYA',
    'kode_cabang' => 'TGL',
  ),
  1157 => 
  array (
    'kode_wilayah' => 'WTGL000046',
    'nama_wilayah' => 'BOJONG-PKL',
    'kode_cabang' => 'TGL',
  ),
  1158 => 
  array (
    'kode_wilayah' => 'WTGL000047',
    'nama_wilayah' => 'BANYU URIP',
    'kode_cabang' => 'TGL',
  ),
  1159 => 
  array (
    'kode_wilayah' => 'WTGL000048',
    'nama_wilayah' => 'BLIGO',
    'kode_cabang' => 'TGL',
  ),
  1160 => 
  array (
    'kode_wilayah' => 'WTGL000049',
    'nama_wilayah' => 'SRAGI',
    'kode_cabang' => 'TGL',
  ),
  1161 => 
  array (
    'kode_wilayah' => 'WTGL000050',
    'nama_wilayah' => 'PS. INDUK BREBES',
    'kode_cabang' => 'TGL',
  ),
  1162 => 
  array (
    'kode_wilayah' => 'WTGL000051',
    'nama_wilayah' => 'COMAL',
    'kode_cabang' => 'TGL',
  ),
  1163 => 
  array (
    'kode_wilayah' => 'WTGL000052',
    'nama_wilayah' => 'KETANGGUNGAN',
    'kode_cabang' => 'TGL',
  ),
  1164 => 
  array (
    'kode_wilayah' => 'WTGL000053',
    'nama_wilayah' => 'KAJEN',
    'kode_cabang' => 'TGL',
  ),
  1165 => 
  array (
    'kode_wilayah' => 'WTGL000054',
    'nama_wilayah' => 'KESESI',
    'kode_cabang' => 'TGL',
  ),
  1166 => 
  array (
    'kode_wilayah' => 'WTGL000055',
    'nama_wilayah' => 'CILEDUG',
    'kode_cabang' => 'TGL',
  ),
  1167 => 
  array (
    'kode_wilayah' => 'WTGL000056',
    'nama_wilayah' => 'SITANGGAL',
    'kode_cabang' => 'TGL',
  ),
  1168 => 
  array (
    'kode_wilayah' => 'WTGL000057',
    'nama_wilayah' => 'BOJONG-KAB.TEGAL',
    'kode_cabang' => 'TGL',
  ),
  1169 => 
  array (
    'kode_wilayah' => 'WTGL000058',
    'nama_wilayah' => 'PADURAKSA',
    'kode_cabang' => 'TGL',
  ),
  1170 => 
  array (
    'kode_wilayah' => 'WTGL000059',
    'nama_wilayah' => 'PASAR GONDANG',
    'kode_cabang' => 'TGL',
  ),
  1171 => 
  array (
    'kode_wilayah' => 'WTGL000060',
    'nama_wilayah' => 'CERIH',
    'kode_cabang' => 'TGL',
  ),
  1172 => 
  array (
    'kode_wilayah' => 'WTGL000061',
    'nama_wilayah' => 'JATINEGARA',
    'kode_cabang' => 'TGL',
  ),
  1173 => 
  array (
    'kode_wilayah' => 'WTGL000062',
    'nama_wilayah' => 'MARGASARI',
    'kode_cabang' => 'TGL',
  ),
  1174 => 
  array (
    'kode_wilayah' => 'WTGL000063',
    'nama_wilayah' => 'KLAMPOK',
    'kode_cabang' => 'TGL',
  ),
  1175 => 
  array (
    'kode_wilayah' => 'WTGL000064',
    'nama_wilayah' => 'PODO SUGIH',
    'kode_cabang' => 'TGL',
  ),
  1176 => 
  array (
    'kode_wilayah' => 'WTGL000065',
    'nama_wilayah' => 'WONOPRINGGO',
    'kode_cabang' => 'TGL',
  ),
  1177 => 
  array (
    'kode_wilayah' => 'WTGL000066',
    'nama_wilayah' => 'DORO',
    'kode_cabang' => 'TGL',
  ),
  1178 => 
  array (
    'kode_wilayah' => 'WTGL000067',
    'nama_wilayah' => 'BUMI JAWA',
    'kode_cabang' => 'TGL',
  ),
  1179 => 
  array (
    'kode_wilayah' => 'WTGL000068',
    'nama_wilayah' => 'BALAPULANG',
    'kode_cabang' => 'TGL',
  ),
  1180 => 
  array (
    'kode_wilayah' => 'WTGL000069',
    'nama_wilayah' => 'JATIBARANG',
    'kode_cabang' => 'TGL',
  ),
  1181 => 
  array (
    'kode_wilayah' => 'WTGL000070',
    'nama_wilayah' => 'LARANGAN',
    'kode_cabang' => 'TGL',
  ),
  1182 => 
  array (
    'kode_wilayah' => 'WTGL000071',
    'nama_wilayah' => 'LOSARI',
    'kode_cabang' => 'TGL',
  ),
  1183 => 
  array (
    'kode_wilayah' => 'WTGL000072',
    'nama_wilayah' => 'SONGGOM',
    'kode_cabang' => 'TGL',
  ),
  1184 => 
  array (
    'kode_wilayah' => 'WTGL000073',
    'nama_wilayah' => 'TONJONG',
    'kode_cabang' => 'TGL',
  ),
  1185 => 
  array (
    'kode_wilayah' => 'WTGL000074',
    'nama_wilayah' => 'WANASARI',
    'kode_cabang' => 'TGL',
  ),
  1186 => 
  array (
    'kode_wilayah' => 'WTGL000075',
    'nama_wilayah' => 'ADIWERNA',
    'kode_cabang' => 'TGL',
  ),
  1187 => 
  array (
    'kode_wilayah' => 'WTGL000076',
    'nama_wilayah' => 'DUKUH TURI',
    'kode_cabang' => 'TGL',
  ),
  1188 => 
  array (
    'kode_wilayah' => 'WTGL000077',
    'nama_wilayah' => 'DUKUH WARU',
    'kode_cabang' => 'TGL',
  ),
  1189 => 
  array (
    'kode_wilayah' => 'WTGL000078',
    'nama_wilayah' => 'KEDUNG BANTENG',
    'kode_cabang' => 'TGL',
  ),
  1190 => 
  array (
    'kode_wilayah' => 'WTGL000079',
    'nama_wilayah' => 'KRAMAT',
    'kode_cabang' => 'TGL',
  ),
  1191 => 
  array (
    'kode_wilayah' => 'WTGL000080',
    'nama_wilayah' => 'PAGER BARANG',
    'kode_cabang' => 'TGL',
  ),
  1192 => 
  array (
    'kode_wilayah' => 'WTGL000081',
    'nama_wilayah' => 'SURADADI',
    'kode_cabang' => 'TGL',
  ),
  1193 => 
  array (
    'kode_wilayah' => 'WTGL000082',
    'nama_wilayah' => 'TALANG',
    'kode_cabang' => 'TGL',
  ),
  1194 => 
  array (
    'kode_wilayah' => 'WTGL000083',
    'nama_wilayah' => 'TARUB',
    'kode_cabang' => 'TGL',
  ),
  1195 => 
  array (
    'kode_wilayah' => 'WTGL000084',
    'nama_wilayah' => 'WARUREJA',
    'kode_cabang' => 'TGL',
  ),
  1196 => 
  array (
    'kode_wilayah' => 'WTGL000085',
    'nama_wilayah' => 'WARUREJA',
    'kode_cabang' => 'TGL',
  ),
  1197 => 
  array (
    'kode_wilayah' => 'WTGL000086',
    'nama_wilayah' => 'AMPEL GADING',
    'kode_cabang' => 'TGL',
  ),
  1198 => 
  array (
    'kode_wilayah' => 'WTGL000087',
    'nama_wilayah' => 'BANTAR BOLANG',
    'kode_cabang' => 'TGL',
  ),
  1199 => 
  array (
    'kode_wilayah' => 'WTGL000088',
    'nama_wilayah' => 'BELIK',
    'kode_cabang' => 'TGL',
  ),
  1200 => 
  array (
    'kode_wilayah' => 'WTGL000089',
    'nama_wilayah' => 'BODEH',
    'kode_cabang' => 'TGL',
  ),
  1201 => 
  array (
    'kode_wilayah' => 'WTGL000090',
    'nama_wilayah' => 'PULO SARI',
    'kode_cabang' => 'TGL',
  ),
  1202 => 
  array (
    'kode_wilayah' => 'WTGL000091',
    'nama_wilayah' => 'TAMAN',
    'kode_cabang' => 'TGL',
  ),
  1203 => 
  array (
    'kode_wilayah' => 'WTGL000092',
    'nama_wilayah' => 'WARUNGPRING',
    'kode_cabang' => 'TGL',
  ),
  1204 => 
  array (
    'kode_wilayah' => 'WTGL000093',
    'nama_wilayah' => 'WATUKUMPUL',
    'kode_cabang' => 'TGL',
  ),
  1205 => 
  array (
    'kode_wilayah' => 'WTGL000094',
    'nama_wilayah' => 'TEGAL SELATAN',
    'kode_cabang' => 'TGL',
  ),
  1206 => 
  array (
    'kode_wilayah' => 'WTGL000095',
    'nama_wilayah' => 'TEGAL BARAT',
    'kode_cabang' => 'TGL',
  ),
  1207 => 
  array (
    'kode_wilayah' => 'WTGL000096',
    'nama_wilayah' => 'TEGAL TIMUR',
    'kode_cabang' => 'TGL',
  ),
  1208 => 
  array (
    'kode_wilayah' => 'WTGL000097',
    'nama_wilayah' => 'KEDUNGWUNI',
    'kode_cabang' => 'TGL',
  ),
  1209 => 
  array (
    'kode_wilayah' => 'WTGR000001',
    'nama_wilayah' => 'PASAR CIPUTAT',
    'kode_cabang' => 'TGR',
  ),
  1210 => 
  array (
    'kode_wilayah' => 'WTGR000002',
    'nama_wilayah' => 'CIPUTAT',
    'kode_cabang' => 'TGR',
  ),
  1211 => 
  array (
    'kode_wilayah' => 'WTGR000003',
    'nama_wilayah' => 'KOTA BUMI',
    'kode_cabang' => 'TGR',
  ),
  1212 => 
  array (
    'kode_wilayah' => 'WTGR000004',
    'nama_wilayah' => 'TANGERANG',
    'kode_cabang' => 'TGR',
  ),
  1213 => 
  array (
    'kode_wilayah' => 'WTGR000005',
    'nama_wilayah' => 'KEBAYORAN LAMA',
    'kode_cabang' => 'TGR',
  ),
  1214 => 
  array (
    'kode_wilayah' => 'WTGR000006',
    'nama_wilayah' => 'NEGLASARI',
    'kode_cabang' => 'TGR',
  ),
  1215 => 
  array (
    'kode_wilayah' => 'WTGR000007',
    'nama_wilayah' => 'PAMULANG',
    'kode_cabang' => 'TGR',
  ),
  1216 => 
  array (
    'kode_wilayah' => 'WTGR000008',
    'nama_wilayah' => 'KEMBANGAN',
    'kode_cabang' => 'TGR',
  ),
  1217 => 
  array (
    'kode_wilayah' => 'WTGR000009',
    'nama_wilayah' => 'KALIDERES',
    'kode_cabang' => 'TGR',
  ),
  1218 => 
  array (
    'kode_wilayah' => 'WTGR000010',
    'nama_wilayah' => 'BATU CEPER',
    'kode_cabang' => 'TGR',
  ),
  1219 => 
  array (
    'kode_wilayah' => 'WTGR000011',
    'nama_wilayah' => 'KARAWACI',
    'kode_cabang' => 'TGR',
  ),
  1220 => 
  array (
    'kode_wilayah' => 'WTGR000012',
    'nama_wilayah' => 'CENGKARENG',
    'kode_cabang' => 'TGR',
  ),
  1221 => 
  array (
    'kode_wilayah' => 'WTGR000013',
    'nama_wilayah' => 'TIGARAKSA',
    'kode_cabang' => 'TGR',
  ),
  1222 => 
  array (
    'kode_wilayah' => 'WTGR000014',
    'nama_wilayah' => 'SEPATAN',
    'kode_cabang' => 'TGR',
  ),
  1223 => 
  array (
    'kode_wilayah' => 'WTGR000015',
    'nama_wilayah' => 'PASAR SENTIONG',
    'kode_cabang' => 'TGR',
  ),
  1224 => 
  array (
    'kode_wilayah' => 'WTGR000016',
    'nama_wilayah' => 'BATU CEPER',
    'kode_cabang' => 'TGR',
  ),
  1225 => 
  array (
    'kode_wilayah' => 'WTGR000017',
    'nama_wilayah' => 'PASAR MAUK',
    'kode_cabang' => 'TGR',
  ),
  1226 => 
  array (
    'kode_wilayah' => 'WTGR000018',
    'nama_wilayah' => 'CILEDUG',
    'kode_cabang' => 'TGR',
  ),
  1227 => 
  array (
    'kode_wilayah' => 'WTGR000019',
    'nama_wilayah' => 'PASAR KEMIS',
    'kode_cabang' => 'TGR',
  ),
  1228 => 
  array (
    'kode_wilayah' => 'WTGR000020',
    'nama_wilayah' => 'PARUNG',
    'kode_cabang' => 'TGR',
  ),
  1229 => 
  array (
    'kode_wilayah' => 'WTGR000021',
    'nama_wilayah' => 'BSD',
    'kode_cabang' => 'TGR',
  ),
  1230 => 
  array (
    'kode_wilayah' => 'WTSM000001',
    'nama_wilayah' => 'TARAJU',
    'kode_cabang' => 'TSM',
  ),
  1231 => 
  array (
    'kode_wilayah' => 'WTSM000002',
    'nama_wilayah' => 'PASAR CIKURUBUK',
    'kode_cabang' => 'TSM',
  ),
  1232 => 
  array (
    'kode_wilayah' => 'WTSM000003',
    'nama_wilayah' => 'PASAR INDIHIANG',
    'kode_cabang' => 'TSM',
  ),
  1233 => 
  array (
    'kode_wilayah' => 'WTSM000004',
    'nama_wilayah' => 'PASAR SINGAPARANA',
    'kode_cabang' => 'TSM',
  ),
  1234 => 
  array (
    'kode_wilayah' => 'WTSM000005',
    'nama_wilayah' => 'PASAR CIAMIS',
    'kode_cabang' => 'TSM',
  ),
  1235 => 
  array (
    'kode_wilayah' => 'WTSM000006',
    'nama_wilayah' => 'PASAR KARANG',
    'kode_cabang' => 'TSM',
  ),
  1236 => 
  array (
    'kode_wilayah' => 'WTSM000007',
    'nama_wilayah' => 'PASAR BANJAR',
    'kode_cabang' => 'TSM',
  ),
  1237 => 
  array (
    'kode_wilayah' => 'WTSM000008',
    'nama_wilayah' => 'CIBUGEL',
    'kode_cabang' => 'TSM',
  ),
  1238 => 
  array (
    'kode_wilayah' => 'WTSM000009',
    'nama_wilayah' => 'PAMEUNGPEUK',
    'kode_cabang' => 'TSM',
  ),
  1239 => 
  array (
    'kode_wilayah' => 'WTSM000010',
    'nama_wilayah' => 'ANDIR',
    'kode_cabang' => 'TSM',
  ),
  1240 => 
  array (
    'kode_wilayah' => 'WTSM000011',
    'nama_wilayah' => 'SIMPANG',
    'kode_cabang' => 'TSM',
  ),
  1241 => 
  array (
    'kode_wilayah' => 'WTSM000012',
    'nama_wilayah' => 'CIAWITALI',
    'kode_cabang' => 'TSM',
  ),
  1242 => 
  array (
    'kode_wilayah' => 'WTSM000013',
    'nama_wilayah' => 'GUNTUR',
    'kode_cabang' => 'TSM',
  ),
  1243 => 
  array (
    'kode_wilayah' => 'WTSM000014',
    'nama_wilayah' => 'MALANGBONG',
    'kode_cabang' => 'TSM',
  ),
  1244 => 
  array (
    'kode_wilayah' => 'WTSM000015',
    'nama_wilayah' => 'PASAR INDIHIANG',
    'kode_cabang' => 'TSM',
  ),
  1245 => 
  array (
    'kode_wilayah' => 'WTSM000016',
    'nama_wilayah' => 'PASAR MAJENANG',
    'kode_cabang' => 'TSM',
  ),
  1246 => 
  array (
    'kode_wilayah' => 'WTSM000017',
    'nama_wilayah' => 'CIMURAH',
    'kode_cabang' => 'TSM',
  ),
  1247 => 
  array (
    'kode_wilayah' => 'WTSM000018',
    'nama_wilayah' => 'TAROGONG',
    'kode_cabang' => 'TSM',
  ),
  1248 => 
  array (
    'kode_wilayah' => 'WTSM000019',
    'nama_wilayah' => 'PASAR PANGANDARAN',
    'kode_cabang' => 'TSM',
  ),
  1249 => 
  array (
    'kode_wilayah' => 'WTSM000020',
    'nama_wilayah' => 'PASAR GEGEURNOONG',
    'kode_cabang' => 'TSM',
  ),
  1250 => 
  array (
    'kode_wilayah' => 'WTSM000021',
    'nama_wilayah' => 'PASAR RAJAPOLAH',
    'kode_cabang' => 'TSM',
  ),
  1251 => 
  array (
    'kode_wilayah' => 'WTSM000022',
    'nama_wilayah' => 'CILIMUS',
    'kode_cabang' => 'TSM',
  ),
  1252 => 
  array (
    'kode_wilayah' => 'WTSM000023',
    'nama_wilayah' => 'KADUNGORA',
    'kode_cabang' => 'TSM',
  ),
  1253 => 
  array (
    'kode_wilayah' => 'WTSM000024',
    'nama_wilayah' => 'LIMBANGAN',
    'kode_cabang' => 'TSM',
  ),
  1254 => 
  array (
    'kode_wilayah' => 'WTSM000025',
    'nama_wilayah' => 'LANGKAP LANGEN',
    'kode_cabang' => 'TSM',
  ),
  1255 => 
  array (
    'kode_wilayah' => 'WTSM000026',
    'nama_wilayah' => 'GARUT KOTA',
    'kode_cabang' => 'TSM',
  ),
  1256 => 
  array (
    'kode_wilayah' => 'WTSM000027',
    'nama_wilayah' => 'BENGKULU (LUAR PULAU)',
    'kode_cabang' => 'TSM',
  ),
  1257 => 
  array (
    'kode_wilayah' => 'WTSM000028',
    'nama_wilayah' => 'CIPEUNDEUY',
    'kode_cabang' => 'TSM',
  ),
  1258 => 
  array (
    'kode_wilayah' => 'WTSM000029',
    'nama_wilayah' => 'CIRAPUHAN',
    'kode_cabang' => 'TSM',
  ),
  1259 => 
  array (
    'kode_wilayah' => 'WTSM000030',
    'nama_wilayah' => 'WADO',
    'kode_cabang' => 'TSM',
  ),
  1260 => 
  array (
    'kode_wilayah' => 'WTSM000031',
    'nama_wilayah' => 'DARMARAJA',
    'kode_cabang' => 'TSM',
  ),
  1261 => 
  array (
    'kode_wilayah' => 'WTSM000032',
    'nama_wilayah' => 'CIAWITALI',
    'kode_cabang' => 'TSM',
  ),
  1262 => 
  array (
    'kode_wilayah' => 'WTSM000033',
    'nama_wilayah' => 'KAWALI',
    'kode_cabang' => 'TSM',
  ),
  1263 => 
  array (
    'kode_wilayah' => 'WTSM000034',
    'nama_wilayah' => 'SUCINARAJA',
    'kode_cabang' => 'TSM',
  ),
  1264 => 
  array (
    'kode_wilayah' => 'WTSM000035',
    'nama_wilayah' => 'GENTENG',
    'kode_cabang' => 'TSM',
  ),
  1265 => 
  array (
    'kode_wilayah' => 'WTSM000036',
    'nama_wilayah' => 'WANARAJA',
    'kode_cabang' => 'TSM',
  ),
  1266 => 
  array (
    'kode_wilayah' => 'WTSM000037',
    'nama_wilayah' => 'KARANGPAWITAN',
    'kode_cabang' => 'TSM',
  ),
  1267 => 
  array (
    'kode_wilayah' => 'WTSM000038',
    'nama_wilayah' => 'SALAWU',
    'kode_cabang' => 'TSM',
  ),
  1268 => 
  array (
    'kode_wilayah' => 'WTSM000039',
    'nama_wilayah' => 'MANONJAYA',
    'kode_cabang' => 'TSM',
  ),
  1269 => 
  array (
    'kode_wilayah' => 'WTSM000040',
    'nama_wilayah' => 'CIBATU',
    'kode_cabang' => 'TSM',
  ),
  1270 => 
  array (
    'kode_wilayah' => 'WTSM000041',
    'nama_wilayah' => 'CISITU',
    'kode_cabang' => 'TSM',
  ),
  1271 => 
  array (
    'kode_wilayah' => 'WTSM000042',
    'nama_wilayah' => 'SUMEDANG',
    'kode_cabang' => 'TSM',
  ),
  1272 => 
  array (
    'kode_wilayah' => 'WTSM000043',
    'nama_wilayah' => 'CISURUPAN',
    'kode_cabang' => 'TSM',
  ),
  1273 => 
  array (
    'kode_wilayah' => 'WTSM000044',
    'nama_wilayah' => 'CIKAJANG',
    'kode_cabang' => 'TSM',
  ),
  1274 => 
  array (
    'kode_wilayah' => 'WTSM000045',
    'nama_wilayah' => 'RANCASALAK',
    'kode_cabang' => 'TSM',
  ),
  1275 => 
  array (
    'kode_wilayah' => 'WTSM000046',
    'nama_wilayah' => 'URUG KAWALU',
    'kode_cabang' => 'TSM',
  ),
  1276 => 
  array (
    'kode_wilayah' => 'WTSM000047',
    'nama_wilayah' => 'LEUWIGOONG',
    'kode_cabang' => 'TSM',
  ),
  1277 => 
  array (
    'kode_wilayah' => 'WTSM000048',
    'nama_wilayah' => 'BANDREK',
    'kode_cabang' => 'TSM',
  ),
  1278 => 
  array (
    'kode_wilayah' => 'WTSM000049',
    'nama_wilayah' => 'CICALENGKA',
    'kode_cabang' => 'TSM',
  ),
  1279 => 
  array (
    'kode_wilayah' => 'WTSM000050',
    'nama_wilayah' => 'BANYURESMI',
    'kode_cabang' => 'TSM',
  ),
  1280 => 
  array (
    'kode_wilayah' => 'WTSM000051',
    'nama_wilayah' => 'LELES',
    'kode_cabang' => 'TSM',
  ),
  1281 => 
  array (
    'kode_wilayah' => 'WTSM000052',
    'nama_wilayah' => 'PASAR PANCASILA',
    'kode_cabang' => 'TSM',
  ),
  1282 => 
  array (
    'kode_wilayah' => 'WTSM000053',
    'nama_wilayah' => 'PERUM SITU GEDE',
    'kode_cabang' => 'TSM',
  ),
  1283 => 
  array (
    'kode_wilayah' => 'WTSM000054',
    'nama_wilayah' => 'RAJA DESA',
    'kode_cabang' => 'TSM',
  ),
  1284 => 
  array (
    'kode_wilayah' => 'WTSM000055',
    'nama_wilayah' => 'SAMARANG',
    'kode_cabang' => 'TSM',
  ),
  1285 => 
  array (
    'kode_wilayah' => 'WTSM000056',
    'nama_wilayah' => 'LEWO',
    'kode_cabang' => 'TSM',
  ),
  1286 => 
  array (
    'kode_wilayah' => 'WTSM000057',
    'nama_wilayah' => 'CIJOLANG',
    'kode_cabang' => 'TSM',
  ),
  1287 => 
  array (
    'kode_wilayah' => 'WTSM000058',
    'nama_wilayah' => 'PANUMBANGAN',
    'kode_cabang' => 'TSM',
  ),
  1288 => 
  array (
    'kode_wilayah' => 'WTSM000059',
    'nama_wilayah' => 'CIPATUJAH',
    'kode_cabang' => 'TSM',
  ),
  1289 => 
  array (
    'kode_wilayah' => 'WTSM000060',
    'nama_wilayah' => 'PASAR WETAN',
    'kode_cabang' => 'TSM',
  ),
  1290 => 
  array (
    'kode_wilayah' => 'WTSM000061',
    'nama_wilayah' => 'SELAAWI',
    'kode_cabang' => 'TSM',
  ),
  1291 => 
  array (
    'kode_wilayah' => 'WTSM000062',
    'nama_wilayah' => 'RANCABAKUNG',
    'kode_cabang' => 'TSM',
  ),
  1292 => 
  array (
    'kode_wilayah' => 'WTSM000063',
    'nama_wilayah' => 'PADAHERANG',
    'kode_cabang' => 'TSM',
  ),
  1293 => 
  array (
    'kode_wilayah' => 'WTSM000064',
    'nama_wilayah' => 'CIGEUREUNG',
    'kode_cabang' => 'TSM',
  ),
  1294 => 
  array (
    'kode_wilayah' => 'WTSM000065',
    'nama_wilayah' => 'GOBRAS TAMANSARI',
    'kode_cabang' => 'TSM',
  ),
  1295 => 
  array (
    'kode_wilayah' => 'WTSM000066',
    'nama_wilayah' => 'SALOPA',
    'kode_cabang' => 'TSM',
  ),
  1296 => 
  array (
    'kode_wilayah' => 'WTSM000067',
    'nama_wilayah' => 'PANANJUNG',
    'kode_cabang' => 'TSM',
  ),
  1297 => 
  array (
    'kode_wilayah' => 'WTSM000068',
    'nama_wilayah' => 'SALEBU',
    'kode_cabang' => 'TSM',
  ),
  1298 => 
  array (
    'kode_wilayah' => 'WTSM000069',
    'nama_wilayah' => 'PANJALU',
    'kode_cabang' => 'TSM',
  ),
  1299 => 
  array (
    'kode_wilayah' => 'WTSM000070',
    'nama_wilayah' => 'SUKAMANTRI',
    'kode_cabang' => 'TSM',
  ),
  1300 => 
  array (
    'kode_wilayah' => 'WTSM000071',
    'nama_wilayah' => 'PASAR REL',
    'kode_cabang' => 'TSM',
  ),
  1301 => 
  array (
    'kode_wilayah' => 'WTSM000072',
    'nama_wilayah' => 'PASAR CINEAM',
    'kode_cabang' => 'TSM',
  ),
  1302 => 
  array (
    'kode_wilayah' => 'WTSM000073',
    'nama_wilayah' => 'KELAPA SAWIT LAKBOK/LANGENSARI',
    'kode_cabang' => 'TSM',
  ),
  1303 => 
  array (
    'kode_wilayah' => 'WTSM000074',
    'nama_wilayah' => 'PASAR SALEBU',
    'kode_cabang' => 'TSM',
  ),
  1304 => 
  array (
    'kode_wilayah' => 'WTSM000075',
    'nama_wilayah' => 'PASAR CIKATOMAS',
    'kode_cabang' => 'TSM',
  ),
  1305 => 
  array (
    'kode_wilayah' => 'WTSM000076',
    'nama_wilayah' => 'PASAR BANJARSARI',
    'kode_cabang' => 'TSM',
  ),
  1306 => 
  array (
    'kode_wilayah' => 'WTSM000077',
    'nama_wilayah' => 'SUKARAJA',
    'kode_cabang' => 'TSM',
  ),
  1307 => 
  array (
    'kode_wilayah' => 'WTSM000078',
    'nama_wilayah' => 'SIDAREJA',
    'kode_cabang' => 'TSM',
  ),
  1308 => 
  array (
    'kode_wilayah' => 'WTSM000079',
    'nama_wilayah' => 'CIKIJING',
    'kode_cabang' => 'TSM',
  ),
  1309 => 
  array (
    'kode_wilayah' => 'WTSM000080',
    'nama_wilayah' => 'CISAYONG',
    'kode_cabang' => 'TSM',
  ),
  1310 => 
  array (
    'kode_wilayah' => 'WTSM000081',
    'nama_wilayah' => 'JAMANIS',
    'kode_cabang' => 'TSM',
  ),
  1311 => 
  array (
    'kode_wilayah' => 'WTSM000082',
    'nama_wilayah' => 'KOTA TASIK',
    'kode_cabang' => 'TSM',
  ),
  1312 => 
  array (
    'kode_wilayah' => 'WTSM000083',
    'nama_wilayah' => 'RANCAH',
    'kode_cabang' => 'TSM',
  ),
  1313 => 
  array (
    'kode_wilayah' => 'WTSM000084',
    'nama_wilayah' => 'SINDANGKASIH',
    'kode_cabang' => 'TSM',
  ),
  1314 => 
  array (
    'kode_wilayah' => 'WTSM000085',
    'nama_wilayah' => 'CIAWI',
    'kode_cabang' => 'TSM',
  ),
  1315 => 
  array (
    'kode_wilayah' => 'WTSM000086',
    'nama_wilayah' => 'CIKALONG',
    'kode_cabang' => 'TSM',
  ),
  1316 => 
  array (
    'kode_wilayah' => 'WTSM000087',
    'nama_wilayah' => 'CIBALONG',
    'kode_cabang' => 'TSM',
  ),
  1317 => 
  array (
    'kode_wilayah' => 'WTSM000088',
    'nama_wilayah' => 'RANCABAKUNG',
    'kode_cabang' => 'TSM',
  ),
  1318 => 
  array (
    'kode_wilayah' => 'WTSM000089',
    'nama_wilayah' => 'KALIPUCANG',
    'kode_cabang' => 'TSM',
  ),
  1319 => 
  array (
    'kode_wilayah' => 'WTSM000090',
    'nama_wilayah' => 'PAMARICAN',
    'kode_cabang' => 'TSM',
  ),
  1320 => 
  array (
    'kode_wilayah' => 'WTSM000091',
    'nama_wilayah' => 'BANJAR',
    'kode_cabang' => 'TSM',
  ),
  1321 => 
  array (
    'kode_wilayah' => 'WTSM000092',
    'nama_wilayah' => 'PARUNGPONTENG',
    'kode_cabang' => 'TSM',
  ),
  1322 => 
  array (
    'kode_wilayah' => 'WTSM000093',
    'nama_wilayah' => 'KARANGNUNGGAL',
    'kode_cabang' => 'TSM',
  ),
);
        $validCabangs = DB::table('cabang')->pluck('kode_cabang')->flip();
        $now = now();
        $filtered = [];

        foreach ($items as $item) {
            if (! isset($validCabangs[$item['kode_cabang']])) {
                continue;
            }
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
            $filtered[] = $item;
        }

        foreach (array_chunk($filtered, 250) as $chunk) {
            DB::table('wilayah')->upsert($chunk, ['kode_wilayah'], ['nama_wilayah', 'kode_cabang', 'updated_at']);
        }
    }
}
