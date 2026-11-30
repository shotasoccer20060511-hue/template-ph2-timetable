<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TimetableController extends Controller
{
    public function index(): View
    {
        // 区画1：月曜日の授業（sql/w01.sql の区画1のSQLに合わせる）
        $mondayCourses = DB::select('
            SELECT period, name, teacher, room
            FROM courses
            WHERE day = 1
            ORDER BY period ASC
        ');

        // 区画2：必修科目（sql/w01.sql の区画2のSQLに合わせる）
        $requiredCourses = DB::select('
            SELECT name, credits
            FROM courses
            WHERE required = true
            ORDER BY id ASC
        ');

        return view('timetable', [
            'mondayCourses' => $mondayCourses,
            'requiredCourses' => $requiredCourses,
        ]);
    }
}