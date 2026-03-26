<script setup>
import { ref } from 'vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps(['subjects'])
const isCreating = ref(false)

const form = useForm({
    name: '',
    code: '',
    type: 'theory',
})

const submit = () => {
    form.post(route('academic.subjects.store'), {
        onSuccess: () => { isCreating.value = false; form.reset() }
    })
}
</script>

<template>
    <Head title="Subjects Master" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-10">
                <div>
                   <h1 class="text-4xl font-black text-slate-900 tracking-tight tracking-tighter italic">Topic Registry</h1>
                   <p class="text-slate-500 mt-1">Official list of all subjects available across the academy.</p>
                </div>
                <button @click="isCreating = !isCreating" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 hover:scale-105 transition-all">
                    {{ isCreating ? 'View Repo' : 'Add New Subject' }}
                </button>
            </div>

            <!-- Form Overlay -->
            <div v-if="isCreating" class="bg-white rounded-[2.5rem] shadow-2xl p-10 mb-10 border border-slate-100 animate-in fade-in zoom-in-95">
                <h2 class="text-2xl font-black mb-8 italic text-indigo-700 tracking-tight tracking-tighter">Subject Configuration</h2>
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest italic">Subject Name</label>
                        <input v-model="form.name" placeholder="Mathematics, Physics, History" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest italic">Topic Code</label>
                        <input v-model="form.code" placeholder="MATH101" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest italic">Academic Nature</label>
                        <select v-model="form.type" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50">
                            <option value="theory">Theory Focused</option>
                            <option value="practical">Practical Laboratory</option>
                            <option value="both">Mixed Method</option>
                        </select>
                    </div>
                    <div class="md:col-span-3 flex justify-end gap-4 mt-4">
                        <button type="submit" class="bg-indigo-600 text-white px-12 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100">
                           Register Subject
                        </button>
                    </div>
                </form>
            </div>

            <!-- List Overlay -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div v-for="sub in subjects" :key="sub.id" class="bg-white rounded-3xl shadow-xl p-6 border-b-4 border-indigo-600 border border-slate-100">
                    <div class="text-xs font-black text-slate-400 uppercase mb-1 italic tracking-widest">{{ sub.code || 'NULL' }}</div>
                    <div class="text-xl font-black text-slate-800 mb-4">{{ sub.name }}</div>
                    <div :class="[
                        sub.type === 'theory' ? 'bg-indigo-100 text-indigo-700' : 
                        sub.type === 'practical' ? 'bg-emerald-100 text-emerald-700' : 'bg-purple-100 text-purple-700',
                        'px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest inline-block'
                    ]">
                        {{ sub.type }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
