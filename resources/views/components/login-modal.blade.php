<div 
    x-data="{ showLoginModal: false }" 
    @open-login-modal.window="showLoginModal = true"
    x-show="showLoginModal" 
    class="relative z-[100]" 
    aria-labelledby="modal-title" 
    role="dialog" 
    aria-modal="true" 
    style="display: none;"
>
    <!-- Background backdrop -->
    <div 
        x-show="showLoginModal"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
    ></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            
            <!-- Modal panel -->
            <div 
                x-show="showLoginModal"
                @click.away="showLoginModal = false"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-[2rem] bg-white dark:bg-slate-900 px-4 pb-4 pt-5 text-left shadow-2xl shadow-indigo-500/10 transition-all sm:my-8 sm:w-full sm:max-w-md sm:p-8 border border-slate-100 dark:border-slate-800"
            >
                <!-- Close Button -->
                <div class="absolute right-4 top-4">
                    <button @click="showLoginModal = false" type="button" class="rounded-full bg-slate-50 dark:bg-slate-800 p-2 text-slate-400 hover:text-slate-500 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition focus:outline-none">
                        <span class="sr-only">Close</span>
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div>
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[1.5rem] bg-indigo-50 dark:bg-indigo-900/30">
                        <svg class="h-10 w-10 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div class="mt-5 text-center sm:mt-6">
                        <h3 class="text-2xl font-black leading-6 text-slate-900 dark:text-white tracking-tight" id="modal-title">Authentication Required</h3>
                        <div class="mt-3">
                            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium leading-relaxed">
                                Please sign in to your account to continue this action. If you don't have an account, you can quickly create one!
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 flex flex-col gap-3">
                    <button @click="window.location.href='/login'" type="button" class="inline-flex w-full justify-center rounded-xl bg-indigo-600 px-3 py-4 text-sm font-black text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition hover:-translate-y-0.5">
                        Log In Now
                    </button>
                    <button @click="window.location.href='/register'" type="button" class="inline-flex w-full justify-center rounded-xl bg-white dark:bg-slate-800 px-3 py-4 text-sm font-black text-slate-900 dark:text-white shadow-sm ring-1 ring-inset ring-slate-200 dark:ring-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition hover:-translate-y-0.5">
                        Create New Account
                    </button>
                </div>
                
                <div class="mt-6 text-center">
                    <p class="text-[11px] text-slate-400 font-semibold">By continuing, you agree to Zila Seba's Terms of Service and Privacy Policy.</p>
                </div>
            </div>
        </div>
    </div>
</div>
