<?php
require_once __DIR__ . '/includes/bootstrap.php';
$ok = false;
$error = '-';
if (isset($_POST['namefull'])) {
    store_require_csrf();
    $namefull = trim((string) $_POST['namefull']);
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) $_POST['phone']);
    $date = trim((string) ($_POST['date'] ?? ''));
    // Default login code for new accounts (historical OTP-style int pass)
    $pass = random_int(10000, 99999);

    if (strlen($namefull) < 5 || strlen($namefull) > 50) {
        $error = 'نام و نام خانوادگی را درست وارد کنید.';
    } elseif (strlen($phone) !== 11) {
        $error = 'شماره موبایل را درست وارد کنید ';
    } elseif (substr($phone, 0, 2) !== '09') {
        $error = 'شماره مبایل خود را با 09 شروع کنید ';
    } else {
        $chk = mysqli_prepare($db, 'SELECT id FROM users WHERE phonenumber = ? LIMIT 1');
        mysqli_stmt_bind_param($chk, 's', $phone);
        mysqli_stmt_execute($chk);
        $chkRes = mysqli_stmt_get_result($chk);
        if (mysqli_fetch_assoc($chkRes)) {
            $error = 'شخص دیگری قبلا با این شماره تلفن ثبت نام کرده است. لطفا با شماره تلفن دیگر امتحان کنید.';
        } else {
            $passCol = store_users_pass_column();
            $ins = mysqli_prepare($db, "INSERT INTO users (`name`,`email`,`{$passCol}`,`phonenumber`,`date`) VALUES (?,?,?,?,?)");
            mysqli_stmt_bind_param($ins, 'ssiss', $namefull, $email, $pass, $phone, $date);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);
            // Issue simulated SMS OTP for first login; keep legacy pass as migration fallback.
            $issued = store_issue_login_otp($phone);
            $_SESSION['signup_pass_hint'] = !empty($issued['hint']) ? $issued['hint'] : $pass;
            $ok = true;
        }
        mysqli_stmt_close($chk);
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>امیراکسسوری</title>
  <link rel="stylesheet" href="./styles/app.css">
    <link rel="stylesheet" href="./styles/site.css">
  <link rel="stylesheet" href="./swiper/swiper.css">
  <!-- ==========================  DARK MODE SCRIPT ============================= -->
  <script type="text/javascript">
    if (
      localStorage.theme === "dark" ||
      (!("theme" in localStorage) &&
        window.matchMedia("(prefers-color-scheme: dark)").matches)
    ) {
      document.documentElement.classList.add("dark");
    } else {
      document.documentElement.classList.remove("dark");
    }
  </script>
</head>

<body>

  <!-- ALL ICONS -->
  <svg class="hidden">
    <symbol id="moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
      <path fill-rule="evenodd"
        d="M9.528 1.718a.75.75 0 0 1 .162.819A8.97 8.97 0 0 0 9 6a9 9 0 0 0 9 9 8.97 8.97 0 0 0 3.463-.69.75.75 0 0 1 .981.98 10.503 10.503 0 0 1-9.694 6.46c-5.799 0-10.5-4.7-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 0 1 .818.162Z"
        clip-rule="evenodd" />
    </symbol>
    <symbol id="sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
      <path
        d="M12 2.25a.75.75 0 0 1 .75.75v2.25a.75.75 0 0 1-1.5 0V3a.75.75 0 0 1 .75-.75ZM7.5 12a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM18.894 6.166a.75.75 0 0 0-1.06-1.06l-1.591 1.59a.75.75 0 1 0 1.06 1.061l1.591-1.59ZM21.75 12a.75.75 0 0 1-.75.75h-2.25a.75.75 0 0 1 0-1.5H21a.75.75 0 0 1 .75.75ZM17.834 18.894a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 1 0-1.061 1.06l1.59 1.591ZM12 18a.75.75 0 0 1 .75.75V21a.75.75 0 0 1-1.5 0v-2.25A.75.75 0 0 1 12 18ZM7.758 17.303a.75.75 0 0 0-1.061-1.06l-1.591 1.59a.75.75 0 0 0 1.06 1.061l1.591-1.59ZM6 12a.75.75 0 0 1-.75.75H3a.75.75 0 0 1 0-1.5h2.25A.75.75 0 0 1 6 12ZM6.697 7.757a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 0 0-1.061 1.06l1.59 1.591Z" />
    </symbol>
  </svg>

  <section class="relative flex items-center justify-center min-h-screen w-full">
    <!-- background -->
    <div class="pointer-events-none absolute inset-0 flex w-screen items-center justify-center overflow-hidden 
  [mask-image:radial-gradient(circle_at_center,rgba(255,255,255,1)_0%,rgba(255,255,255,0)_85%)]">

      <svg
        class="absolute left-0 top-0 h-full w-full stroke-black/10 stroke-[2] 
    [mask-image:radial-gradient(circle_at_center,rgba(255,255,255,1)_20%,rgba(255,255,255,0)_95%)] dark:stroke-white/10">
        <rect width="100%" height="100%" stroke-width="0" fill="url(#grid-pattern)"></rect>
        <defs>
          <pattern id="grid-pattern" viewBox="0 0 64 64" width="60" height="60" patternUnits="userSpaceOnUse">
            <path d="M64 0H0V64" fill="none"></path>
          </pattern>
        </defs>
      </svg>
    </div>

    <div class="relative w-[27rem] mx-5 flex flex-col justify-center py-12 px-4 md:px-8 bg-white dark:bg-gray-800 shadow-md rounded-xl">
      <div class="flex items-center justify-center">
        <button class="toggle-theme absolute left-2 top-2 flex-center p-1.5 rounded-full text-gray-300">
          <svg class="inline-block dark:hidden size-5">
            <use href="#moon" />
          </svg>
          <svg class="hidden dark:inline size-5">
            <use href="#sun" />
          </svg>
        </button>
        <a href="index.php" class="flex flex-col text-center">
          <span class="font-MorabbaMedium text-4xl flex items-center">
            <span class="text-blue-500">امیر</span> اکسسوری
          </span>
        </a>
      </div>
      <div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 lg:mt-0">
                <div class="flex items-center justify-between">
                <h2 class="font-DanaMedium text-lg">اطلاعات حساب کاربری</h2>
                </div>
               <form class="mt-5 grid grid-cols-12 gap-5 child:col-span-12 child:lg:col-span-6" action="signin.php" method="POST">
                <?= store_csrf_field() ?>
                <!-- ITEM -->
                 <div>
                    <label for="namefull" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        نام و نام خانوادگی
                    </label>
                    <div class="mt-3 relative">
                        <input type="text" name="namefull" id="namefull"
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                      
                    </div>
                  </div>
                <!-- ITEM -->
                 <div>
                    <label for="phone" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        شماره موبایل
                    </label>
                    <div class="mt-3 relative">
                        <input type="text" placeholder="090000000 " name="phone" id="phone"
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                        
                    </div>
                  </div>
                <!-- ITEM -->
                 <div>
                    <label for="gmail" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        ایمیل
                    </label>
                    <div class="mt-3 relative">
                        <input type="email" placeholder="ایمیل خود را وارد کنید" name="email" id="gmail"
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                      
                    </div>
                  </div>
                <!-- ITEM -->
                 <div>
                    <label for="date" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        تاریخ تولد :
                    </label>
                    <div class="mt-3 relative">
                        <input type="text" placeholder="1400/1/1" name="date" 
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                        
                    </div>
                  </div>
                <!-- ITEM -->
                 <button class="yazdan open-user-menu mr-2 bg-blue-500 flex items-center gap-x-1 font-DanaMedium text-white p-2 rounded-lg text-sm" type='submit'>
                        <svg class="size-5">
                            <use href="#bars-3" />
                        </svg>
                        ثبت 
                    </button>
                </form>
                <p class="mt-8 text-center text-sm/6 text-gray-500 dark:text-gray-300">
                      در صورت داشتن اکانت  <a href='login.php'><span class="text-blue-400"> کلیک  </span><a>  کنید
                </p>
               </div>
               <?php
        if ($ok){
        $hint = isset($_SESSION['signup_pass_hint']) ? (int) $_SESSION['signup_pass_hint'] : 0;
        unset($_SESSION['signup_pass_hint']);
        echo '
        <div class="alert alert-success text-center space-y-2">
        <p>پنل کاربری شما با موفقیت ایجاد شد</p>
        <p class="text-sm">کد ورود شما: <strong dir="ltr">' . e((string) $hint) . '</strong></p>
        <p class="text-xs text-gray-500">این کد را برای ورود نگه دارید (تا راه‌اندازی پیامک)</p>
        </div>
        <meta http-equiv="refresh" content="6; url=login.php">
        ';
        }elseif ($error !== '-'){
                echo '
                <p class="text-error">
                '.e($error).'
                </p>
                ';
        }
       ?>
    </div>
    
  </section>
  

  <script src="scripts/app.js"></script>

</body>


</html>