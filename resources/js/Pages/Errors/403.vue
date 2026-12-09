<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    message: {
        type: String,
        default: 'You do not have permission to access this page.',
    },
});
</script>

<template>
    <AppLayout>
        <Head title="403 - Unauthorized" />

        <div class="min-h-[65vh] flex items-center justify-center px-4">
            <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200/80 shadow-xs p-8 text-center space-y-4">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>

                <div class="space-y-1">
                    <div class="text-xs font-bold uppercase tracking-wider text-rose-600">Error 403</div>
                    <h1 class="text-xl font-extrabold text-slate-900">Access Denied</h1>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ message }}
                    </p>
                </div>

                <div class="pt-2">
                    <Link
                        :href="route('dashboard')"
                        class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl shadow-xs transition"
                    >
                        Back to Dashboard
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
