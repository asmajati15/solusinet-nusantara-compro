<?php

/**
 * Helpers File PHP
 */
if (!function_exists("convert_date")) {
    function convert_date($date)
    {
        $day = date("D", strtotime($date));
        $day_number = date("d", strtotime($date));
        $month = date("m", strtotime($date));
        $year = date("Y", strtotime($date));

        return convert_day($day) .
            ", " .
            $day_number .
            " " .
            convert_month($month) .
            " " .
            $year;
    }
}

/**
 * Convert Month
 */
if (!function_exists("convert_month")) {
    function convert_month($index)
    {
        $arr = [
            "00" => "",
            "01" => "Januari",
            "02" => "Febuari",
            "03" => "Maret",
            "04" => "April",
            "05" => "Mei",
            "06" => "Juni",
            "07" => "Juli",
            "08" => "Agustus",
            "09" => "September",
            "10" => "Oktober",
            "11" => "Novermber",
            "12" => "Desember",
        ];

        if (isset($arr[$index])) {
            return $arr[$index];
        } else {
            return "Undefined Month";
        }
    }
}

/**
 * Convert Day
 */
if (!function_exists("convert_day")) {
    function convert_day($index = "")
    {
        $arr = [
            "Sun" => "Minggu",
            "Mon" => "Senin",
            "Tue" => "Selasa",
            "Wed" => "Rabu",
            "Thu" => "Kamis",
            "Fri" => "Jumat",
            "Sat" => "Sabtu",
        ];

        if (isset($arr[$index])) {
            return $arr[$index];
        } else {
            return "Undefined Day";
        }
    }
}

function tokenGenerator($id_seminar, $id_workshop, $prefix = "PD")
{
    $first = ($id_seminar + $id_workshop) * 15;
    $next = $first . $id_workshop;
    $done = $prefix . $next;
    return $done;
}

function http_request($url)
{
    // persiapkan curl
    $ch = curl_init();

    // set url
    curl_setopt($ch, CURLOPT_URL, $url);

    // set user agent
    curl_setopt(
        $ch,
        CURLOPT_USERAGENT,
        "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13"
    );

    // return the transfer as a string
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    // $output contains the output string
    $output = curl_exec($ch);

    // tutup curl
    curl_close($ch);

    // mengembalikan hasil curl
    return $output;
}

/**
 * fungsi untuk mengecek permission
 */
function userCan($name, $permission)
{
    if (Encore\Admin\Facades\Admin::user()->can($name)) {
        return true;
    }
    return Encore\Admin\Facades\Admin::user()->can("{$name}.{$permission}");
}

function createLogs($desc)
{
    return (new App\Infrastructure\Helpers\ActivityLogs())->create($desc);
}

function createLogsNotAuth($userData, $desc)
{
    return (new App\Infrastructure\Helpers\ActivityLogs())->createNotAuth($userData, $desc);
}

function renderToHTML($json)
{
    $result = "";
    try {
        $quill = new \DBlackborough\Quill\Render($json);
        $result = $quill->render();
    } catch (\Exception $e) {
        echo $e->getMessage();
    }

    return $result;
}

function checkExtensions($array, $ext)
{
    if (!in_array($ext, $array)) {
        return false;
    } else {
        return true;
    }

    // dd();
}

function StorageUpload(
    $disk,
    $file,
    $prefix = "FILE-",
    $array_ext = null,
    $ext = null
) {
    // dd($array_ext && !checkExtensions($array_ext, $file->getClientOriginalExtension()));
    if (
        $array_ext &&
        !checkExtensions($array_ext, $file->getClientOriginalExtension())
    ) {
        return [
            "status" => false,
            "keterangan" => "Ext File yang di Upload Salah",
        ];
    }

    $namefile=$file->getClientOriginalName();

    // dd('asda');
    // dd($file);
    // dd($storagePath = \Illuminate\Support\Facades\Storage::disk($disk)->write(
    //     $prefix,
    //     $file
    // ));

    try {
        $now = \Carbon\Carbon::now()->format("Y-m-d_H-i-s");

        if (!$ext) {
            $ext = $file->getClientOriginalExtension();
        }

        // $imagename = $prefix . $now . rand(1, 1000000) . '.' . $ext;

        $storagePath = \Illuminate\Support\Facades\Storage::disk($disk)->write(
            $prefix,
            $file
        );

        return [
            "status" => true,
            "name" => basename($storagePath),
        ];

        // return $imagename;
    } catch (Exception $e) {
        return [
            "status" => false,
            "keterangan" => "Gagal Upload File",
        ];
    }
}

function getFile($file)
{
    $array = explode(".", $file);

    // dd(count($array));
    $ext = $array[count($array) - 1];
    $slug = "";
    for ($a = 0; $a < count($array) - 1; $a++) {
        if ($a == 0) {
            $dot = "";
        } else {
            $dot = ".";
        }
        $slug = $slug . $dot . $array[$a];
    }
    // dd('a');
    return [
        "ext" => $ext,
        "slug" => $slug,
    ];
}
