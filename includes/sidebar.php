<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shadow-xl z-20">
    
    <div class="h-16 flex items-center px-6 border-b border-slate-800">
        <div class="font-bold text-xl tracking-wider text-blue-400">
            DPWH<span class="text-white">IPCR</span>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto py-4">
        <nav class="px-3 space-y-1">

            <!-- My IPCR -->
            <a href="ipcr.php"
               class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition
               <?= $current == 'ipcr.php' ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                
                <img src="../includes/icon/dashboard.png"
                     class="h-5 w-5 mr-3 <?= $current == 'ipcr.php' ? 'opacity-100' : 'opacity-70 group-hover:opacity-100' ?>"
                     alt="Dashboard">

                My IPCR
            </a>

            <!-- Tasks -->
            <a href="task.php"
               class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition
               <?= $current == 'task.php' ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                
                <img src="../includes/icon/clipboard.png"
                     class="h-5 w-5 mr-3 filter invert brightness-0 <?= $current == 'task.php' ? 'opacity-100' : 'opacity-70 group-hover:opacity-100' ?>"
                     alt="Tasks">

                Tasks
            </a>

            <!-- Performance Analytics -->
            <a href="analytics.php"
               class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition
               <?= $current == 'analytics.php' ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                
                <img src="../includes/icon/analytics.png"
                     class="h-5 w-5 mr-3 <?= $current == 'analytics.php' ? 'opacity-100' : 'opacity-70 group-hover:opacity-100' ?>"
                     alt="Analytics">

                Performance Analytics
            </a>

            <!-- Saved IPCR -->
            <a href="saved_ipcr.php"
               class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition
               <?= $current == 'saved_ipcr.php' ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">

                <img src="../includes/icon/clipboard.png"
                     class="h-5 w-5 mr-3 filter invert brightness-0 <?= $current == 'saved_ipcr.php' ? 'opacity-100' : 'opacity-70 group-hover:opacity-100' ?>"
                     alt="Saved IPCR">

                SAVED IPCR
            </a>

        </nav>
    </div>

    <div class="p-4 border-t border-slate-800">
        <div class="flex items-center">
            <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-sm font-bold">
                <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-white">
                    <?= explode(' ', $user['full_name'])[0] ?>
                </p>
                <a href="logout.php" class="text-xs text-slate-400 hover:text-white">Sign out</a>
            </div>
        </div>
    </div>

</aside>