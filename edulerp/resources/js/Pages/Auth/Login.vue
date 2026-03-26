<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    })
}
</script>

<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <div class="flex justify-center mb-4">
                <span class="text-indigo-600 text-3xl font-extrabold uppercase">EduERP</span>
            </div>
            
            <h2 class="text-xl font-bold text-center text-gray-800 mb-6">Sign in to your school</h2>
            
            <form @submit.prevent="submit">
                <div>
                    <label class="block font-medium text-sm text-gray-700">Email Address</label>
                    <input 
                        v-model="form.email" 
                        type="email" 
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                        required 
                        autofocus 
                        autocomplete="username" 
                    />
                    <div v-if="form.errors.email" class="text-red-600 text-xs mt-1 font-medium">{{ form.errors.email }}</div>
                </div>

                <div class="mt-4">
                    <div class="flex justify-between items-center text-sm">
                        <label class="block font-medium text-gray-700">Password</label>
                        <a href="/forgot-password" class="text-indigo-600 hover:text-indigo-500">Forgot password?</a>
                    </div>
                    <input 
                        v-model="form.password" 
                        type="password" 
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                        required 
                        autocomplete="current-password" 
                    />
                    <div v-if="form.errors.password" class="text-red-600 text-xs mt-1 font-medium">{{ form.errors.password }}</div>
                </div>

                <div class="block mt-4">
                    <label class="flex items-center">
                        <input 
                            type="checkbox" 
                            v-model="form.remember" 
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" 
                        />
                        <span class="ms-2 text-sm text-gray-600 font-medium">Keep me signed in</span>
                    </label>
                </div>

                <div class="mt-6">
                    <button 
                        type="submit"
                        class="w-full bg-indigo-600 text-white px-4 py-2.5 rounded-md font-bold hover:bg-indigo-700 transition-colors disabled:opacity-50" 
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Signing in...' : 'Sign in' }}
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center text-xs text-gray-500">
                &copy; {{ new Date().getFullYear() }} EduERP SaaS. All rights reserved.
            </div>
        </div>
    </div>
</template>
