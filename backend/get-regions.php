<?php
header('Content-Type: application/json');

$regions = [
    'Yangon' => ['Bahan', 'Dagon', 'East Dagon'],
    'Mandalay' => ['Amarapura', 'Chanayethazan'],
    'Naypyidaw' => ['Ottarathiri', 'Pobbathiri'],
    'Yangon'=> ["Bahan", "Dagon", "East Dagon", "North Dagon", "North Okkalapa", "South Okkalapa", "Pazundaung", "Tamwe", "Thingangyun", "Yankin"],
    "Mandalay"=> ["Amarapura", "Chanayethazan", "Chanmyathazi", "Mahaaungmye", "Patheingyi", "Pyigyidagun"],
    "Naypyidaw"=> ["Ottarathiri", "Pobbathiri", "Tatkon", "Zeyarthiri"],
    "Sagaing"=> ["Sagaing", "Monywa", "Shwebo", "Katha", "Kawlin"],
    "Bago"=> ["Bago", "Taungoo", "Pyay", "Tharrawaddy"],
    "Magway"=> ["Magway", "Minbu", "Thayet", "Pakokku"],
    "Mawlamyine"=> ["Mawlamyine", "Thanbyuzayat", "Ye"],
    "Taunggyi"=> ["Taunggyi", "Nyaungshwe", "Kalaw"],
    "Remote"=> ["Remote"]
];

echo json_encode($regions);
?> 