<script setup>
import { ref, computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps({
    schedules: Array,
    sections: Array,
    subjects: Array,
    academicYears: Array,
})

const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday']
const selectedSectionId = ref(props.sections[0]?.id || '')

const sectionSchedules = computed(() => {
    return props.schedules.filter(s => s.section_id == selectedSectionId.value)
})

const isScheduling = ref(false)
const form = useForm({
    section_id: '',
    subject_id: '',
    day_of_week: 'monday',
    start_time: '08:00',
    end_time: '09:00',
    academic_year_id: props.academicYears[0]?.id || '',
    room_number: '',
})

const submit = () => {
    form.section_id = selectedSectionId.value
    form.post(route('academic.schedules.store'), {
        onSuccess: () => {
            isScheduling.value = false
            form.reset('subject_id', 'start_time', 'end_time', 'room_number')
        }
    })
}

const getClassesForDay = (day) => {
    return sectionSchedules.value.filter(s => s.day_of_week === day)
        .sort((a, b) => a.start_time.localeCompare(b.start_time))
}
</script>

<template>
    <Head title="Weekly Timetables" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight tracking-tighter italic uppercase underline decoration-indigo-500 decoration-8 underline-offset-8">Timetable Engine</h1>
                    <p class="text-slate-500 mt-4 font-bold uppercase tracking-widest text-xs border-l-4 border-slate-300 pl-4">Master schedule for academic units</p>
                </div>
                
                <div class="flex items-center gap-4 bg-white p-3 rounded-2xl shadow-xl border border-slate-100">
                    <span class="text-xs font-black text-slate-400 uppercase ml-2 tracking-widest">Active Section:</span>
                    <select v-model="selectedSectionId" class="h-12 px-6 rounded-xl border-none bg-slate-50 font-black text-indigo-600 focus:ring-0">
                        <option v-for="sec in sections" :key="sec.id" :value="sec.id">{{ sec.grade?.name }} - {{ sec.name }}</option>
                    </select>
                    <button @click="isScheduling = true" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-black shadow-lg shadow-indigo-100 hover:scale-105 transition-all text-sm uppercase">Add Slot</button>
                </div>
            </div>

            <!-- Add Slot Form Modal (Mini) -->
            <div v-if="isScheduling" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4 animate-in fade-in">
                <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10 relative border-8 border-indigo-50">
                    <button @click="isScheduling = false" class="absolute top-6 right-6 text-slate-400 hover:text-rose-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                    <h2 class="text-2xl font-black mb-8 italic tracking-tighter">New Timetable Allocation</h2>
                    <form @submit.prevent="submit" class="space-y-6">
                         <div>
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2 block">Instructional Topic</label>
                            <select v-model="form.subject_id" class="w-full h-14 px-6 rounded-2xl border-slate-200 font-bold">
                                <option value="">Select Subject</option>
                                <option v-for="sub in subjects" :key="sub.id" :value="sub.id">{{ sub.name }}</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2 block">Day</label>
                                <select v-model="form.day_of_week" class="w-full h-14 px-6 rounded-2xl border-slate-200 uppercase font-black text-xs">
                                    <option v-for="day in days" :key="day" :value="day">{{ day }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2 block">Classroom</label>
                                <input v-model="form.room_number" placeholder="B-201" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2 block">Begins At</label>
                                <input v-model="form.start_time" type="time" class="w-full h-14 px-6 rounded-2xl border-slate-200 font-black" />
                            </div>
                            <div>
                                <label class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2 block">Ends At</label>
                                <input v-model="form.end_time" type="time" class="w-full h-14 px-6 rounded-2xl border-slate-200 font-black" />
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black shadow-2xl shadow-indigo-100 hover:scale-[1.02] transition-all text-lg">Allocate Slot &rarr;</button>
                    </form>
                </div>
            </div>

            <!-- Weekly Planner Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-6 gap-6">
                <!-- Day Column -->
                <div v-for="day in days" :key="day" class="space-y-4">
                    <div class="bg-slate-900 text-white p-4 rounded-2xl text-center shadow-lg">
                        <span class="text-xs font-black uppercase tracking-[0.2em] italic">{{ day }}</span>
                    </div>
                    
                    <div class="space-y-4 min-h-[500px] bg-white/50 border-2 border-dashed border-slate-100 rounded-3xl p-2 group transition-all hover:bg-slate-50">
                        <div v-for="slot in getClassesForDay(day)" :key="slot.id" class="bg-white p-6 rounded-2xl shadow-lg shadow-indigo-50/50 border-l-8 border-indigo-500 animate-in zoom-in-95 fill-mode-both">
                            <div class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2">{{ slot.start_time.substring(0, 5) }} &mdash; {{ slot.end_time.substring(0, 5) }}</div>
                            <div class="text-lg font-black text-slate-800 leading-tight mb-1">{{ slot.subject?.name }}</div>
                            <div class="flex justify-between items-center mt-4 pt-4 border-t border-slate-50">
                                <span class="bg-slate-100 text-slate-400 px-3 py-1 rounded-lg text-[9px] font-black uppercase">{{ slot.room_number || 'MAIN' }}</span>
                                <div class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></div>
                            </div>
                        </div>
                        
                        <div v-if="getClassesForDay(day).length === 0" class="h-64 flex items-center justify-center text-slate-200 font-black italic text-sm tracking-widest select-none pt-4 uppercase">
                            No Classes
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>
