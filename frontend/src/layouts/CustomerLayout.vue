<template>
    <div class="fixed inset-0 flex bg-slate-50 lao-char overflow-hidden z-[9999]">

        <aside class="w-20 lg:w-64 bg-[#0f172a] text-white flex flex-col transition-all duration-300 flex-shrink-0">
            <div class="p-6 flex items-center gap-3">
                <div class="bg-indigo-500 p-2 rounded-xl text-xl">☕</div>
                <span class="font-black text-xl hidden lg:block tracking-wider uppercase">Customer</span>
            </div>

            <nav class="flex-1 px-4 space-y-2 mt-4">
                <router-link to="/order" class="flex items-center gap-4 p-4 rounded-2xl transition-all group"
                    :class="$route.path === '/order' ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800'">
                    <span class="text-xl">📋</span>
                    <span class="font-bold hidden lg:block text-sm">ເມນູອາຫານ</span>
                </router-link>

                <router-link to="/order/history" class="flex items-center gap-4 p-4 rounded-2xl transition-all group"
                    :class="$route.path === '/order/history' ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800'">
                    <span class="text-xl">⏳</span>
                    <span class="font-bold hidden lg:block text-sm">ປະຫວັດການສັ່ງ</span>
                </router-link>
            </nav>

            <div class="p-6">
                <div class="bg-slate-800/50 p-4 rounded-2xl border border-slate-700 hidden lg:block text-center">
                    <p class="text-[10px] text-slate-500 uppercase font-black tracking-widest">Table No.</p>
                    <p class="text-2xl font-black text-indigo-400">{{ $route.query.table || '01' }}</p>
                </div>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50">
            <router-view />
        </main>
    </div>
</template>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

/* ເຊື່ອງ scrollbar ຂອງ sidebar */
aside::-webkit-scrollbar {
    display: none;
}
</style>