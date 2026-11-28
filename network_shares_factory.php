<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Network_shares_model::class, function (Faker\Generator $faker) {
    $shares = [
        ['name' => 'Shared', 'from' => '//fileserver.example.invalid/Shared', 'type' => 'smbfs', 'on' => '/Volumes/Shared'],
        ['name' => 'Home', 'from' => '//fileserver.example.invalid/Homes/demo', 'type' => 'smbfs', 'on' => '/Volumes/Home'],
        ['name' => 'Time Machine', 'from' => 'afp://backup.example.invalid/Backups', 'type' => 'afpfs', 'on' => '/Volumes/Time Machine'],
        ['name' => 'Projects', 'from' => 'nfs://nas.example.invalid:/export/projects', 'type' => 'nfs', 'on' => '/Volumes/Projects'],
    ];
    $s = $faker->randomElement($shares);

    return [
        'name' => $s['name'],
        'mntfromname' => $s['from'],
        'fstypename' => $s['type'],
        'fsmtnonname' => $s['on'],
        'automounted' => $faker->boolean(40) ? 1 : 0,
    ];
});
