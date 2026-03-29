<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;


// Route::get('think', function () {
//     return 'hello,ThinkPHP6!';
// });

Route::get('/submit.php', '/pay/submit');
Route::any('/api/Software/verify', '/api/verify');
Route::any('/api/Software/heartbeat', '/api/heartbeat');
Route::any('/api/Software/checkOrder', '/api/checkOrder');
Route::any('/api/Software/PCNotify', '/api/PCNotify');
Route::any('/api/report', '/api/x_appNotify');
Route::any('/api/Software/clerkVerify', '/api/clerkVerify');
Route::any('/api/Software/clerkNotify', '/api/clerkNotify');
