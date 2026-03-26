<script setup>
import { reactive } from 'vue'
import { Head, useForm, Link } from '@inertiajs/vue3'

const props = defineProps(['schedule', 'students', 'existingMarks'])

const state = reactive({
    marks: props.students.map(s => ({
        student_id: s.id,
        first_name: s.first_name,
        last_name: s.last_name,
        admission_number: s.admission_number,
        marks_obtained: props.existingMarks[s.id]?.marks_obtained || 0,
        attendance_status: props.existingMarks[s.id]?.attendance_status || 'present'
    }))
})

const form = useForm({
    marks: []
})

const submit = () => {
    form.marks = state.marks
    form.post(route('academic.exams.marks.store', props.schedule.id))
}
</script>

<template>
    <Head title="Performance Entry Terminal" />

    <div class="min-h-screen bg-slate-50 py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            
            <div class="mb-12 flex justify-between items-end">
                <div>
                    <Link :href="route('academic.exams.index')" class="text-slate-400 font-bold text-xs uppercase mb-2 block hover:text-rose-600 transition-colors">&larr; Back to Exam Hub</Link>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter uppercase italic">Score Entry Protocol</h1>
                    <div class="text-rose-600 font-black text-xs uppercase tracking-[0.2em] mt-3 bg-rose-50 px-4 py-2 rounded-xl inline-block shadow-inner italic">
                         {{ schedule.subject?.name }} | {{ schedule.grade?.name }} | {{ schedule.exam?.name }}
                    </div>
                </div>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-slate-100">
                <table class="w-full text-left">
                    <thead class="bg-slate-900 text-white font-black uppercase text-[10px] tracking-widest italic h-20">
                        <tr>
                            <th class="p-8">Student Archive</th>
                            <th class="p-8">Attendance</th>
                            <th class="p-8 text-right">Marks (Total {{ schedule.max_marks }})</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-bold italic">
                        <tr v-for="student in state.marks" :key="student.student_id" class="group hover:bg-slate-50 transition-all">
                            <td class="p-8">
                                <div class="text-lg text-slate-800 leading-tight">{{ student.first_name }} {{ student.last_name }}</div>
                                <div class="text-[9px] text-slate-400 uppercase tracking-widest">{{ student.admission_number }}</div>
                            </td>
                            <td class="p-8">
                                <select v-model="student.attendance_status" class="bg-slate-50 border-none rounded-xl text-[10px] font-black uppercase tracking-widest text-indigo-600 px-4 py-2 focus:ring-0">
                                    <option value="present">Present</option>
                                    <option value="absent">Absent</option>
                                    <option value="late">Late</option>
                                </select>
                            </td>
                            <td class="p-8 text-right">
                                <input v-model="student.marks_obtained" type="number" class="w-24 h-12 rounded-xl border-slate-200 text-center font-black text-rose-600 focus:ring-rose-50 focus:border-rose-300" />
                            </td>
                        </tr>
                        <tr v-if="state.marks.length === 0">
                             <td colspan="3" class="p-32 text-center text-slate-200 uppercase font-black italic text-2xl tracking-tighter">No registered students for this grade.</td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="state.marks.length > 0" class="p-12 bg-slate-50 flex justify-end">
                    <button type="submit" :disabled="form.processing" class="bg-rose-600 text-white px-12 py-5 rounded-3xl font-black text-xl italic uppercase tracking-tighter shadow-2xl shadow-rose-100 hover:scale-105 transition-all">
                        {{ form.processing ? 'Transferring Marks...' : 'Finalize Entries &rarr;' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
