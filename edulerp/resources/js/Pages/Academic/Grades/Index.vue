<script setup>
import { ref } from 'vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps({
    grades: Array,
    availableSubjects: Array,
})

const isCreating = ref(false)
const editingGrade = ref(null)

const form = useForm({
    name: '',
    code: '',
    description: '',
    subject_ids: [],
})

const submit = () => {
    if (editingGrade.value) {
        form.put(route('academic.grades.update', editingGrade.value.id), {
            onSuccess: () => { isCreating.value = false; editingGrade.value = null; form.reset() }
        })
    } else {
        form.post(route('academic.grades.store'), {
            onSuccess: () => { isCreating.value = false; form.reset() }
        })
    }
}

const edit = (grade) => {
    editingGrade.value = grade
    form.name = grade.name
    form.code = grade.code
    form.description = grade.description
    form.subject_ids = grade.subjects.map(s => s.id)
    isCreating.value = true
}
</script>

<template>
    <Head title="Academic Grades" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-10">
                <div>
                   <h1 class="text-4xl font-black text-slate-900 tracking-tight tracking-tighter">Grade Management</h1>
                   <p class="text-slate-500 mt-1">Define the academic levels and curricula for your school.</p>
                </div>
                <button @click="isCreating = !isCreating; editingGrade = null; form.reset()" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 hover:scale-105 transition-all">
                    {{ isCreating ? 'View All Grades' : 'Add New Grade' }}
                </button>
            </div>

            <!-- Form Overlay -->
            <div v-if="isCreating" class="bg-white rounded-[2.5rem] shadow-2xl p-10 mb-10 border border-slate-100 animate-in fade-in zoom-in-95">
                <h2 class="text-2xl font-black mb-8">{{ editingGrade ? 'Edit Grade Structure' : 'New Grade Configuration' }}</h2>
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest">Full Name</label>
                        <input v-model="form.name" placeholder="e.g. Grade 10" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest">Short Code</label>
                        <input v-model="form.code" placeholder="G10" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-4 uppercase tracking-widest">Curriculum (Subjects)</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            <label v-for="sub in availableSubjects" :key="sub.id" class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors">
                                <input type="checkbox" v-model="form.subject_ids" :value="sub.id" class="sr-only peer" />
                                <div class="w-6 h-6 border-2 border-slate-300 rounded-lg flex items-center justify-center peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all text-white font-black text-xs">✓</div>
                                <span class="text-xs font-bold text-slate-600">{{ sub.name }}</span>
                            </label>
                        </div>
                    </div>
                    <div class="md:col-span-2 flex justify-end gap-4 mt-4">
                        <button type="submit" class="bg-indigo-600 text-white px-12 py-4 rounded-2x rounded-2xl font-black shadow-xl shadow-indigo-100">
                            {{ editingGrade ? 'Save Structural Changes' : 'Initialize Grade' }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Grade Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="grade in grades" :key="grade.id" class="bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden relative group">
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-16 h-16 bg-slate-900 text-white rounded-2xl flex items-center justify-center text-2xl font-black italic shadow-lg">
                                {{ grade.code }}
                            </div>
                            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                <button @click="edit(grade)" class="p-3 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                                </button>
                            </div>
                        </div>
                        
                        <h3 class="text-2xl font-black text-slate-800 mb-2">{{ grade.name }}</h3>
                        
                        <div class="flex gap-4 mb-6">
                            <div class="flex flex-col">
                                <span class="text-xs font-black text-slate-400 uppercase">Sections</span>
                                <span class="text-lg font-black text-slate-700">{{ grade.sections.length }} Units</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xs font-black text-slate-400 uppercase">Subjects</span>
                                <span class="text-lg font-black text-slate-700">{{ grade.subjects.length }} Topics</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                             <span v-for="sub in grade.subjects.slice(0, 3)" :key="sub.id" class="bg-slate-100 text-slate-500 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider">
                                {{ sub.name }}
                             </span>
                             <span v-if="grade.subjects.length > 3" class="text-slate-400 text-[10px] font-black self-center">+{{ grade.subjects.length - 3 }} more</span>
                        </div>
                    </div>
                    <div class="h-2 w-full bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                </div>
            </div>
        </div>
    </div>
</template>
