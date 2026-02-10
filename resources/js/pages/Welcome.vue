<script setup lang="ts">
import {  Head, Link } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';
import { Inertia } from '@inertiajs/inertia';
withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);



</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    
    <div class="min-h-screen bg-linear-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <!-- Main Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                <!-- Card Header with Gradient -->
                <div class="bg-linear-to-r from-blue-600 to-indigo-600 dark:from-blue-500 dark:to-indigo-500 p-8 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold text-white mb-2">Welcome</h1>
                    <p class="text-blue-100 text-lg">Task Manager</p>
                </div>

                <!-- Card Body -->
                <div class="p-8">
                    <!-- If user is already logged in -->
                    <div v-if="$page.props.auth.user" class="text-center flex flex-col gap-3">
                        <p class="text-slate-600 dark:text-slate-300 mb-6">
                            You're already logged in!
                        </p>
                        <Link
                            href="/tasks"
                            class="inline-flex items-center justify-center w-full px-6 py-3 bg-linear-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Go to Dashboard
                        </Link>
                        <!-- <Link href="/logout" method="post" as="button"  class="inline-flex items-center justify-center w-full px-6 py-3 bg-linear-to-r bg-red-600 cursor-pointer text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            Logout
                        </Link> -->
                    </div>

                    <!-- If user is not logged in -->
                    <template v-else>
                        <p class="text-center text-slate-600 dark:text-slate-300 mb-8">
                            Get started by logging in or creating a new account
                        </p>

                        <div class="space-y-4">
                            <!-- Login Button -->
                            <Link
                                :href="login()"
                                class="flex items-center justify-center w-full px-6 py-3 bg-linear-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Log In
                            </Link>

                            <!-- Register Button -->
                            <Link
                                v-if="canRegister"
                                :href="register()"
                                class="flex items-center justify-center w-full px-6 py-3 bg-white dark:bg-slate-700 border-2 border-slate-300 dark:border-slate-600 hover:border-blue-500 dark:hover:border-blue-400 text-slate-700 dark:text-slate-200 font-medium rounded-lg transition-all duration-200 hover:shadow-md transform hover:-translate-y-0.5"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                Create Account
                            </Link>
                        </div>
                    </template>
                </div>

                <!-- Card Footer -->
                <div class="px-8 py-4 bg-slate-50 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-700">
                    <p class="text-center text-sm text-slate-500 dark:text-slate-400">
                        Organize your tasks efficiently
                    </p>
                </div>
            </div>

            
        </div>
    </div>
</template>