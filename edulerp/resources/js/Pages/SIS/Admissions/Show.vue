<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps(['application'])
const approveForm = useForm({})

const approve = () => {
    approveForm.post(route('sis.admissions.approve', props.application.id))
}
</script>

<template>
    <Head title="Review Application" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-4xl mx-auto bg-white rounded-[2.5rem] shadow-2xl p-12 overflow-hidden relative">
            
            <!-- Side Decoration -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50/50 rounded-bl-full -mr-12 -mt-12"></div>

            <div class="flex justify-between items-start mb-12">
                <div>
                    <Link :href="route('sis.admissions.index')" class="text-slate-400 font-black text-xs uppercase hover:text-indigo-600 mb-2 block transition-colors">&larr; Back to Admissions</Link>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tight">{{ application.applicant_name }}</h1>
                    <div class="mt-4 flex items-center gap-4">
                        <span class="bg-indigo-600 text-white px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest shadow-lg shadow-indigo-100">APP-{{ application.application_number }}</span>
                        <span class="bg-slate-100 text-slate-500 px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest">SUBMITTED ON {{ new Date(application.created_at).toLocaleDateString() }}</span>
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <button @click="approve" v-if="application.status !== 'approved'" class="bg-emerald-600 text-white px-10 py-5 rounded-3xl font-black shadow-2xl shadow-emerald-50 hover:scale-105 transition-all text-xl">Approve Admission &rarr;</button>
                    <div v-else class="bg-emerald-50 text-emerald-700 px-10 py-5 rounded-3xl font-black border-4 border-emerald-100 text-center text-xl">APPLICATION APPROVED ✅</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
                <!-- Left: Profile -->
                <div class="space-y-12">
                    <section>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6 px-1 border-l-4 border-indigo-600">Student Profile</h3>
                        <dl class="space-y-4">
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <dt class="text-slate-400 font-bold">Gender</dt>
                                <dd class="font-black text-slate-800 uppercase">{{ application.gender }}</dd>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <dt class="text-slate-400 font-bold">Date of Birth</dt>
                                <dd class="font-black text-slate-800">{{ new Date(application.date_of_birth).toLocaleDateString() }}</dd>
                            </div>
                            <div class="flex justify-between py-1">
                                <dt class="text-slate-400 font-bold">Grade Targeting</dt>
                                <dd class="font-black text-indigo-600 text-xl">{{ application.grade?.name }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="bg-slate-50 p-8 rounded-3xl">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6 px-1 border-l-4 border-slate-300">Guardian Data</h3>
                        <div class="space-y-6">
                            <div>
                                <div class="text-slate-400 text-xs font-black uppercase tracking-wider">Primary Contact</div>
                                <div class="text-xl font-black text-slate-800">{{ application.parent_name }}</div>
                            </div>
                            <div class="flex gap-8">
                                <div>
                                    <div class="text-slate-400 text-xs font-black uppercase tracking-wider">Phone</div>
                                    <div class="font-bold text-slate-800">{{ application.parent_phone }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-400 text-xs font-black uppercase tracking-wider">Email</div>
                                    <div class="font-bold text-slate-800">{{ application.parent_email }}</div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Right: Status / Notes -->
                <div class="space-y-12">
                     <section>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6 px-1 border-l-4 border-amber-600">Administrative Notes</h3>
                        <div class="bg-amber-50 p-8 rounded-3xl border-2 border-amber-100 text-amber-900 font-bold leading-relaxed shadow-sm min-h-[200px]">
                            {{ application.notes || 'No administrative notes provided with this application.' }}
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>
