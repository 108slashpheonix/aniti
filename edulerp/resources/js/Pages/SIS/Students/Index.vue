<script setup>
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps(['students'])
</script>

<template>
    <Head title="Student Registry" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-10">
                <div>
                   <h1 class="text-4xl font-black text-slate-900 tracking-tight">Student Registry</h1>
                   <p class="text-slate-500 mt-1">Official list of all currently enrolled students.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="student in students" :key="student.id" class="group bg-white rounded-[2rem] shadow-xl hover:shadow-indigo-100 transition-all border border-slate-100 overflow-hidden">
                    <div class="p-8">
                        <div class="flex items-center gap-6 mb-6">
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl font-black italic">
                                {{ student.first_name[0] }}{{ student.last_name[0] }}
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-800">{{ student.first_name }} {{ student.last_name }}</h3>
                                <p class="text-indigo-600 font-bold text-xs uppercase tracking-widest">{{ student.admission_number }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-8">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400 font-bold">Grade / Section</span>
                                <span class="font-black text-slate-700">{{ student.section?.grade?.name || 'Unassigned' }} / {{ student.section?.name || 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400 font-bold">Session</span>
                                <span class="font-black text-slate-700">{{ student.academic_year?.name }}</span>
                            </div>
                        </div>

                        <Link :href="route('sis.students.show', student.id)" class="block w-full text-center bg-slate-50 text-slate-800 py-4 rounded-xl font-black hover:bg-indigo-600 hover:text-white transition-all">
                            View Full Profile
                        </Link>
                    </div>
                </div>
                
                <div v-if="students.length === 0" class="md:col-span-3 py-20 text-center">
                    <div class="text-slate-300 text-6xl mb-4">📚</div>
                    <h3 class="text-slate-800 font-black text-xl">Registry is Empty</h3>
                    <p class="text-slate-400">Approved admissions will appear here once converted.</p>
                </div>
            </div>
        </div>
    </div>
</template>
