<?php
$files = array_merge(
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/*/*.blade.php'),
    glob('C:/Users/GigaRezka/Herd/perpus/resources/views/layouts/*.blade.php')
);

$target = <<<EOD
        <!-- Logout -->
        <div class="px-3 pb-4 pt-3 border-t border-slate-800">
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:bg-red-500/10 hover:text-red-400">
                    <i class="fas fa-sign-out-alt w-4 text-center"></i> Akhiri Sesi
                </button>
            </form>
        </div>
EOD;

$target2 = <<<EOD
        <div class="px-3 pb-4 pt-3 border-t border-slate-800">
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:bg-red-500/10 hover:text-red-400">
                    <i class="fas fa-sign-out-alt w-4 text-center"></i> Akhiri Sesi
                </button>
            </form>
        </div>
EOD;

$replacement = <<<EOD
        <!-- Bottom Actions -->
        <div class="px-3 pb-4 pt-3 border-t border-slate-800 flex flex-col gap-1">
            <a href="{{ route('pengaturan.index') }}" class="sidebar-link {{ request()->routeIs('pengaturan.index') ? 'active' : '' }}">
                <i class="fas fa-cog w-4 text-center"></i> Pengaturan
            </a>
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:bg-red-500/10 hover:text-red-400">
                    <i class="fas fa-sign-out-alt w-4 text-center"></i> Akhiri Sesi
                </button>
            </form>
        </div>
EOD;

$sistemBlock = <<<EOD
            <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Sistem</p>
            <a href="{{ route('pengaturan.index') }}" class="sidebar-link active">
                <i class="fas fa-cog w-4 text-center"></i> Pengaturan
            </a>
EOD;

$sistemBlockInactive = <<<EOD
            <p class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Sistem</p>
            <a href="{{ route('pengaturan.index') }}" class="sidebar-link">
                <i class="fas fa-cog w-4 text-center"></i> Pengaturan
            </a>
EOD;

$count = 0;
foreach($files as $f){
    if(is_file($f)){
        $content = file_get_contents($f);
        $original = $content;

        // Strip carriage returns in case of varying line endings
        $content = str_replace("\r\n", "\n", $content);
        $sistemBlockCnl = str_replace("\r\n", "\n", $sistemBlock);
        $sistemBlockInactiveCnl = str_replace("\r\n", "\n", $sistemBlockInactive);
        
        $content = str_replace($sistemBlockCnl . "\n", "", $content);
        $content = str_replace($sistemBlockInactiveCnl . "\n", "", $content);
        $content = str_replace($sistemBlockCnl, "", $content);
        $content = str_replace($sistemBlockInactiveCnl, "", $content);

        $tCnl = str_replace("\r\n", "\n", $target);
        $tCnl2 = str_replace("\r\n", "\n", $target2);
        $rCnl = str_replace("\r\n", "\n", $replacement);
        
        $content = str_replace($tCnl, $rCnl, $content);
        $content = str_replace($tCnl2, $rCnl, $content);

        if($content !== $original){ // compare carefully, wait if only \r changed, we want to fix \r?
            // Re-normalize to original platform if needed, but it's okay, PHP handles it.
            file_put_contents($f, $content);
            echo "Processed $f\n";
            $count++;
        }
    }
}
echo "Total modified: $count\n";
