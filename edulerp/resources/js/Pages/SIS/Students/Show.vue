<script setup>
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps(['student'])
</script>

<template>
    <Head :title="student.first_name + ' ' + student.last_name" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-6xl mx-auto">
            
            <div class="mb-12 flex items-center justify-between">
                <Link :href="route('sis.students.index')" class="bg-white px-6 py-3 rounded-2xl shadow-sm text-slate-400 font-bold hover:text-indigo-600 transition-all">&larr; Back to Registry</Link>
                <div class="flex gap-4">
                    <button class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-black shadow-lg shadow-indigo-100 italic transition-all hover:scale-105">Generate ID Card</button>
                    <button class="bg-white text-slate-800 px-8 py-3 rounded-2xl font-black border border-slate-200 transition-all hover:scale-105">Emergency Call</button>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] shadow-2xl p-12 relative overflow-hidden border border-slate-100">
                
                <!-- Background Decoration -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-50/50 rounded-bl-full -mr-16 -mt-16 pointer-events-none"></div>

                <div class="flex flex-col md:flex-row gap-16 relative z-10">
                    
                    <!-- Profile Card -->
                    <div class="w-full md:w-1/3 text-center">
                        <div class="w-48 h-48 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-[2.5rem] mx-auto flex items-center justify-center text-6xl text-white font-black italic shadow-2xl shadow-indigo-200 mb-8 border-8 border-white/20">
                            {{ student.first_name[0] }}{{ student.last_name[0] }}
                        </div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ student.first_name }} {{ student.last_name }}</h1>
                        <p class="text-indigo-600 font-bold uppercase tracking-widest text-sm mt-2">Registration ID: {{ student.admission_number }}</p>
                        
                        <div class="mt-8 flex justify-center gap-3">
                            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest">{{ student.status }}</span>
                            <span class="bg-slate-100 text-slate-500 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest">{{ student.academic_year?.name }}</span>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="flex-1 space-y-16">
                        
                        <!-- Academic Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                            <section>
                                <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-6 border-b-2 border-indigo-600 inline-block pb-1">Academic Status</h3>
                                <dl class="space-y-4">
                                    <div class="flex justify-between py-1 border-b border-slate-50">
                                        <dt class="text-slate-400 font-bold italic">Current Grade</dt>
                                        <dd class="font-black text-slate-800 text-xl">{{ student.section?.grade?.name || 'GEN-1' }}</dd>
                                    </div>
                                    <div class="flex justify-between py-1 border-b border-slate-50">
                                        <dt class="text-slate-400 font-bold italic">Assigned Section</dt>
                                        <dd class="font-black text-slate-800 text-xl">{{ student.section?.name || 'UNASSIGNED' }}</dd>
                                    </div>
                                    <div class="flex justify-between py-1">
                                        <dt class="text-slate-400 font-bold italic">Enrolled Since</dt>
                                        <dd class="font-black text-slate-800">{{ new Date(student.admission_date).toLocaleDateString() }}</dd>
                                    </div>
                                </dl>
                            </section>

                            <section>
                                <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-6 border-b-2 border-emerald-500 inline-block pb-1">Guardian Network</h3>
                                <div v-for="parent in student.parents" :key="parent.id" class="bg-slate-50 p-6 rounded-3xl mb-4 border border-slate-100 shadow-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="font-black text-slate-800 text-lg">{{ parent.name }}</div>
                                        <span class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-[10px] font-black uppercase">{{ parent.relation }}</span>
                                    </div>
                                    <div class="text-sm font-bold text-slate-500 mb-1 flex items-center gap-2">
                                        📞 {{ parent.phone }}
                                    </div>
                                    <div class="text-sm font-bold text-slate-500 flex items-center gap-2">
                                        📧 {{ parent.email }}
                                    </div>
                                </div>
                            </section>
                        </div>

                        <!-- Stats Section (Optional Mock) -->
                        <div class="grid grid-cols-3 gap-6">
                            <div class="bg-indigo-50/30 p-6 rounded-3xl text-center border border-indigo-50">
                                <div class="text-3xl font-black text-indigo-700">92%</div>
                                <div class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mt-1">Attendance</div>
                            </div>
                            <div class="bg-purple-50/30 p-6 rounded-3xl text-center border border-purple-50">
                                <div class="text-3xl font-black text-purple-700">A+</div>
                                <div class="text-[10px] font-black text-purple-400 uppercase tracking-widest mt-1">Last Result</div>
                            </div>
                            <div class="bg-emerald-50/30 p-6 rounded-3xl text-center border border-emerald-50">
                                <div class="text-3xl font-black text-emerald-700">PAID</div>
                                <div class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mt-1">Fee Status</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
