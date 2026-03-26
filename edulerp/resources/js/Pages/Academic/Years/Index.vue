<script setup>
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps(['years'])
const form = useForm({
    name: '',
    start_date: '',
    end_date: '',
    status: 'active',
})

const submit = () => {
    form.post(route('academic.years.store'), {
        onSuccess: () => form.reset()
    })
}
</script>

<template>
    <Head title="Academic Sessions" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-black text-slate-900 mb-10 tracking-tight tracking-tighter italic">Administrative Sessions</h1>
            
            <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 mb-12 border border-slate-100">
                <h2 class="text-xl font-black text-indigo-700 mb-8 italic tracking-widest uppercase">Initialize New Session Cycle</h2>
                <form @submit.prevent="submit" class="grid grid-cols-2 gap-8">
                    <div class="col-span-2">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 italic">Session Label</label>
                        <input v-model="form.name" placeholder="2026 - 2027 Academic Cycle" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 italic">Official Start</label>
                        <input v-model="form.start_date" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 italic">Official End</label>
                        <input v-model="form.end_date" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50" />
                    </div>
                    <div class="col-span-2 flex justify-end gap-4 mt-4">
                        <button type="submit" class="bg-indigo-600 text-white px-12 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 italic transition-all hover:scale-105 uppercase tracking-widest text-sm">Deploy Cycle &rarr;</button>
                    </div>
                </form>
            </div>

            <div class="space-y-6">
                <div v-for="year in years" :key="year.id" class="bg-white p-8 rounded-3xl shadow-xl flex justify-between items-center border border-slate-100 group transition-all hover:bg-indigo-50/10">
                    <div>
                        <div class="text-2xl font-black text-slate-800 mb-1 italic tracking-tight tracking-tighter">{{ year.name }}</div>
                        <div class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ new Date(year.start_date).toDateString() }} &mdash; {{ new Date(year.end_date).toDateString() }}</div>
                    </div>
                    <div :class="[
                        year.status === 'active' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-500',
                        'px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest italic shadow-xl shadow-white ring-4 ring-white'
                    ]">
                        {{ year.status }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
