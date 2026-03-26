<script setup>
import { ref } from 'vue'
import { Head, useForm, Link } from '@inertiajs/vue3'

const props = defineProps(['exams', 'academicYears', 'grades', 'subjects', 'schedules'])
const activeTab = ref('sessions')

const examForm = useForm({
    name: '',
    academic_year_id: props.academicYears[0]?.id || '',
    start_date: '',
})

const scheduleForm = useForm({
    exam_id: '',
    grade_id: '',
    subject_id: '',
    exam_date: '',
    start_time: '',
    end_time: '',
})

const submitExam = () => examForm.post(route('academic.exams.store'), { onSuccess: () => examForm.reset() })
const submitSchedule = () => scheduleForm.post(route('academic.exams.schedules.store'), { onSuccess: () => scheduleForm.reset() })
</script>

<template>
    <Head title="Examination Master" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter uppercase italic">Board of Examinations</h1>
                    <p class="text-slate-500 mt-2 font-bold uppercase tracking-widest text-xs border-l-4 border-rose-600 pl-4">Academic Evaluation and Result Management</p>
                </div>
                <div class="flex gap-4 p-2 bg-white rounded-3xl shadow-xl">
                    <button @click="activeTab = 'sessions'" :class="activeTab === 'sessions' ? 'bg-slate-900 text-white' : 'text-slate-400'" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest italic transition-all">Sessions</button>
                    <button @click="activeTab = 'schedule'" :class="activeTab === 'schedule' ? 'bg-slate-900 text-white' : 'text-slate-400'" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest italic transition-all">Daily Planner</button>
                    <button @click="activeTab = 'entry'" :class="activeTab === 'entry' ? 'bg-slate-900 text-white' : 'text-slate-400'" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest italic transition-all">Score Entry</button>
                </div>
            </div>

            <!-- Tab: Sessions -->
            <div v-if="activeTab === 'sessions'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-10 rounded-[3rem] shadow-2xl border-4 border-dashed border-slate-100 flex flex-col justify-center">
                    <h3 class="text-xl font-black mb-6 italic tracking-tighter">Initialize Exam Cycle</h3>
                    <form @submit.prevent="submitExam" class="space-y-6">
                        <input v-model="examForm.name" placeholder="e.g. Mid-term 2026" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                        <input v-model="examForm.start_date" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                        <button type="submit" class="w-full bg-rose-600 text-white py-5 rounded-2xl font-black uppercase text-xs italic tracking-widest shadow-xl shadow-rose-100">Activate Board</button>
                    </form>
                </div>

                <div v-for="exam in exams" :key="exam.id" class="bg-white p-10 rounded-[3rem] shadow-xl border border-slate-100 relative group overflow-hidden">
                     <div class="absolute top-0 right-0 p-8">
                         <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center font-black italic shadow-inner">
                            EE
                         </div>
                    </div>
                    <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1 italic">Exam Session</div>
                    <h2 class="text-3xl font-black text-slate-800 mb-6 leading-tight">{{ exam.name }}</h2>
                    <div class="flex gap-4">
                         <span class="bg-slate-50 text-slate-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest italic">{{ exam.academic_year?.name }}</span>
                         <span class="bg-rose-100 text-rose-700 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest italic">{{ exam.start_date }}</span>
                    </div>
                </div>
            </div>

            <!-- Tab: Schedule -->
            <div v-if="activeTab === 'schedule'" class="bg-white rounded-[4rem] shadow-2xl p-12 mb-12 border-8 border-slate-50">
                 <h2 class="text-2xl font-black mb-10 italic">Time & Subject Allocation</h2>
                 <form @submit.prevent="submitSchedule" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Exam Session</label>
                        <select v-model="scheduleForm.exam_id" class="w-full h-14 px-6 rounded-2xl border-slate-200">
                             <option value="">Select Session</option>
                             <option v-for="e in exams" :key="e.id" :value="e.id">{{ e.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Level / Grade</label>
                        <select v-model="scheduleForm.grade_id" class="w-full h-14 px-6 rounded-2xl border-slate-200">
                             <option value="">Select Grade</option>
                             <option v-for="g in grades" :key="g.id" :value="g.id">{{ g.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Topic / Subject</label>
                        <select v-model="scheduleForm.subject_id" class="w-full h-14 px-6 rounded-2xl border-slate-200">
                             <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Date</label>
                        <input v-model="scheduleForm.exam_date" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Start</label>
                        <input v-model="scheduleForm.start_time" type="time" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                    </div>
                    <div class="flex items-end">
                         <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black uppercase text-xs italic tracking-widest shadow-2xl">Deploy Slot &rarr;</button>
                    </div>
                 </form>
            </div>

            <!-- Tab: Entry -->
            <div v-if="activeTab === 'entry' || activeTab === 'schedule'" class="space-y-6">
                <div v-for="s in schedules" :key="s.id" class="bg-white p-8 rounded-3xl shadow-xl border border-slate-100 flex justify-between items-center group transition-all hover:border-rose-200">
                    <div class="flex gap-8">
                        <div class="bg-rose-50 text-rose-600 w-16 h-16 rounded-2xl flex items-center justify-center font-black italic shadow-inner">
                            {{ s.subject?.name[0] }}
                        </div>
                        <div>
                            <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest">{{ s.exam?.name }}</div>
                            <h4 class="text-xl font-black text-slate-800">{{ s.subject?.name }} - {{ s.grade?.name }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 uppercase italic">{{ s.exam_date }} @ {{ s.start_time }}</p>
                        </div>
                    </div>
                    <Link :href="route('academic.exams.marks.entry', s.id)" class="bg-slate-50 text-slate-900 px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest italic hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                        Entry Terminal &rarr;
                    </Link>
                </div>
                <div v-if="schedules.length === 0" class="py-32 text-center bg-white rounded-[4rem] border-4 border-dashed border-slate-100 font-black text-slate-200 italic text-2xl uppercase">No exam schedules found.</div>
            </div>

        </div>
    </div>
</template>
