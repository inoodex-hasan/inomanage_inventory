<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    status: {
        type: Number,
        required: true,
    },
    message: {
        type: String,
        default: '',
    },
});

const title = computed(() => ({
    403: 'Access Denied',
    404: 'Page Not Found',
    419: 'Session Expired',
    500: 'Server Error',
    503: 'Service Unavailable',
}[props.status] || 'Error'));

const description = computed(() => {
    if (props.message) return props.message;
    return {
        403: 'You do not have permission to access this page.',
        404: 'The page you are looking for could not be found.',
        419: 'Your session has expired. Please refresh and try again.',
        500: 'Something went wrong on our end. Please try again later.',
        503: 'The service is temporarily unavailable. Please try again soon.',
    }[props.status] || 'An unexpected error occurred.';
});
</script>

<template>
    <AppLayout>
        <Head :title="`${status} - ${title}`" />

        <div class="min-h-[65vh] flex items-center justify-center px-4">
            <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200/80 shadow-xs p-8 text-center space-y-4">
                <div
                    class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center border"
                    :class="status === 403 ? 'bg-rose-50 border-rose-100 text-rose-600' : 'bg-indigo-50 border-indigo-100 text-indigo-600'"
                >
                    <svg v-if="status === 403" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <svg v-else class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <div class="space-y-1">
                    <div
                        class="text-xs font-bold uppercase tracking-wider"
                        :class="status === 403 ? 'text-rose-600' : 'text-indigo-600'"
                    >
                        Error {{ status }}
                    </div>
                    <h1 class="text-xl font-extrabold text-slate-900">{{ title }}</h1>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ description }}</p>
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
