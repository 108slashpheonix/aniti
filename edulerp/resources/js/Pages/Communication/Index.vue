<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
    circulars: Array,
    notif_logs: Array,
})

const activeTab = ref('circulars')

const circularForm = useForm({
    title: '',
    content: '',
    target_audience: 'all',
    requires_acknowledgement: false,
})

const quickMsgForm = useForm({
    type: 'sms',
    recipient_phone: '',
    recipient_email: '',
    subject: '',
    message: '',
})

const submitCircular = () => {
    circularForm.post(route('communication.circulars.store'), {
        onSuccess: () => {
            circularForm.reset()
            activeTab.value = 'circulars'
        }
    })
}

const submitQuickMsg = () => {
    quickMsgForm.post(route('communication.quick_message.store'), {
        onSuccess: () => {
            quickMsgForm.reset()
            activeTab.value = 'logs'
        }
    })
}
</script>

<template>
    <Head title="Communication Hub — EduERP" />

    <div class="min-h-screen bg-slate-50 flex">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col p-6 space-y-8">
            <div class="text-2xl font-black tracking-tighter italic">Edu<span class="text-indigo-400">ERP</span></div>
            
            <nav class="flex-1 space-y-2">
                <Link :href="route('dashboard')" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition text-slate-400 hover:text-white group">
                    <span class="text-xl">🏠</span>
                    <span class="font-bold tracking-tight">Dashboard</span>
                </Link>
                <Link :href="route('communication.index')" class="flex items-center space-x-3 p-3 rounded-xl bg-indigo-600 shadow-lg shadow-indigo-900/50 text-white group">
                    <span class="text-xl text-indigo-200">📡</span>
                    <span class="font-bold tracking-tight">Communication</span>
                </Link>
                <div class="pt-4 pb-2 px-3 text-[10px] font-black uppercase tracking-widest text-slate-500">Other Modules</div>
                <Link href="/sis/admissions" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition text-slate-400 hover:text-white group">
                    <span>🏢</span> <span class="text-sm font-bold">SIS & Admissions</span>
                </Link>
                <Link href="/academic/grades" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition text-slate-400 hover:text-white group">
                    <span>📚</span> <span class="text-sm font-bold">Academic Setup</span>
                </Link>
            </nav>

            <div class="pt-6 border-t border-slate-800">
                <Link href="/logout" method="post" as="button" class="w-full text-left p-3 rounded-xl text-rose-400 hover:bg-rose-950/30 transition flex items-center space-x-3 font-bold">
                    <span>🚪</span> <span>Sign Out</span>
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-10 overflow-auto">
            <header class="mb-10 flex justify-between items-end">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Communication Hub</h1>
                    <p class="text-slate-500 font-medium">Broadcast alerts, circulars, and notifications.</p>
                </div>
                <div class="flex space-x-2">
                    <button @click="activeTab = 'circular_form'" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">
                        + New Circular
                    </button>
                    <button @click="activeTab = 'quick_msg'" class="bg-indigo-50 text-indigo-700 px-5 py-2.5 rounded-xl font-bold border border-indigo-100 hover:bg-indigo-100 transition">
                        ⚡ Quick Alert
                    </button>
                </div>
            </header>

            <!-- Tabs -->
            <div class="flex space-x-6 border-b border-slate-200 mb-8">
                <button @click="activeTab = 'circulars'" :class="activeTab === 'circulars' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-400'" class="pb-4 font-bold tracking-tight">
                    All Circulars
                </button>
                <button @click="activeTab = 'logs'" :class="activeTab === 'logs' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-400'" class="pb-4 font-bold tracking-tight">
                    Notification Logs
                </button>
            </div>

            <!-- View: Circulars List -->
            <div v-if="activeTab === 'circulars'" class="grid gap-4">
                <div v-if="circulars.length === 0" class="p-20 text-center bg-white rounded-3xl border border-slate-100 shadow-sm">
                    <div class="text-5xl mb-4">📭</div>
                    <div class="text-slate-400 font-bold">No circulars posted yet.</div>
                </div>
                <div v-for="circular in circulars" :key="circular.id" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:ring-2 hover:ring-indigo-100 transition group">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-lg text-xs font-black uppercase tracking-widest">{{ circular.target_audience }}</span>
                        <span class="text-slate-400 text-xs font-medium">{{ new Date(circular.created_at).toLocaleDateString() }}</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2 group-hover:text-indigo-600 transition">{{ circular.title }}</h3>
                    <p class="text-slate-600 leading-relaxed mb-4">{{ circular.content }}</p>
                    <div class="pt-4 border-t border-slate-50 flex items-center justify-between text-xs font-bold text-slate-400">
                        <div class="flex items-center space-x-2">
                            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center">👤</span>
                            <span>Posted by Admin</span>
                        </div>
                        <div v-if="circular.requires_acknowledgement" class="flex items-center text-amber-600 italic">
                            <span>Acknowledgment Required</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View: Circular Form -->
            <div v-if="activeTab === 'circular_form'" class="max-w-2xl bg-white p-8 rounded-3xl border border-slate-200 shadow-xl">
                <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center space-x-3">
                    <span class="bg-indigo-100 p-2 rounded-xl text-indigo-600">✍️</span>
                    <span>Compose Circular</span>
                </h2>
                <form @submit.prevent="submitCircular" class="space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Notice Title</label>
                        <input v-model="circularForm.title" type="text" class="w-full bg-slate-50 border-0 ring-1 ring-slate-200 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 transition font-bold" placeholder="e.g. Annual Sports Day 2026">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Target Audience</label>
                        <select v-model="circularForm.target_audience" class="w-full bg-slate-50 border-0 ring-1 ring-slate-200 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 transition font-bold">
                            <option value="all">Everyone</option>
                            <option value="staff">Staff Only</option>
                            <option value="parents">Parents Only</option>
                            <option value="students">Students Only</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Content</label>
                        <textarea v-model="circularForm.content" rows="6" class="w-full bg-slate-50 border-0 ring-1 ring-slate-200 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 transition font-medium" placeholder="Write your announcement here..."></textarea>
                    </div>
                    <div class="flex items-center space-x-3 bg-indigo-50 p-4 rounded-xl border border-indigo-100">
                        <input v-model="circularForm.requires_acknowledgement" type="checkbox" id="ack" class="w-5 h-5 rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500">
                        <label for="ack" class="text-sm font-bold text-indigo-900">Request acknowledgment from recipients</label>
                    </div>
                    <div class="flex pt-4">
                        <button type="submit" :disabled="circularForm.processing" class="bg-slate-900 text-white px-8 py-4 rounded-xl font-black hover:bg-slate-800 transition flex items-center space-x-3 shadow-2xl">
                            <span v-if="circularForm.processing">Processing...</span>
                            <span v-else>🚀 Post Circular</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- View: Quick Alert Form -->
            <div v-if="activeTab === 'quick_msg'" class="max-w-2xl bg-white p-8 rounded-3xl border border-slate-200 shadow-xl">
                <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center space-x-3">
                    <span class="bg-amber-100 p-2 rounded-xl text-amber-600">⚡</span>
                    <span>Quick Alert / Broadcast</span>
                </h2>
                <form @submit.prevent="submitQuickMsg" class="space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Message Channel</label>
                        <div class="grid grid-cols-4 gap-2">
                            <button v-for="type in ['sms', 'email', 'whatsapp', 'push']" :key="type" type="button" @click="quickMsgForm.type = type" :class="quickMsgForm.type === type ? 'bg-amber-600 text-white ring-amber-600' : 'bg-slate-50 text-slate-500 ring-slate-200'" class="p-3 rounded-xl font-black text-[10px] uppercase tracking-tighter ring-1 transition">
                                {{ type }}
                            </button>
                        </div>
                    </div>
                    <div v-if="quickMsgForm.type === 'sms' || quickMsgForm.type === 'whatsapp'">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Phone Number</label>
                        <input v-model="quickMsgForm.recipient_phone" type="text" class="w-full bg-slate-50 border-0 ring-1 ring-slate-200 rounded-xl p-4 focus:ring-2 focus:ring-amber-500 transition font-bold" placeholder="+1234567890">
                    </div>
                    <div v-if="quickMsgForm.type === 'email'">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                        <input v-model="quickMsgForm.recipient_email" type="email" class="w-full bg-slate-50 border-0 ring-1 ring-slate-200 rounded-xl p-4 focus:ring-2 focus:ring-amber-500 transition font-bold" placeholder="recipient@example.com">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Message Content</label>
                        <textarea v-model="quickMsgForm.message" rows="4" class="w-full bg-slate-50 border-0 ring-1 ring-slate-200 rounded-xl p-4 focus:ring-2 focus:ring-amber-500 transition font-medium" placeholder="E.g. School will remain closed tomorrow due to heavy rain."></textarea>
                    </div>
                    <div class="flex pt-4">
                        <button type="submit" :disabled="quickMsgForm.processing" class="bg-amber-600 text-white px-8 py-4 rounded-xl font-black hover:bg-amber-700 transition flex items-center space-x-3 shadow-2xl">
                            <span v-if="quickMsgForm.processing">Sending...</span>
                            <span v-else>📡 Send Now</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- View: Logs -->
            <div v-if="activeTab === 'logs'" class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-400">Channel</th>
                            <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-400">Recipient</th>
                            <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-400">Message</th>
                            <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-400">Status</th>
                            <th class="p-4 text-xs font-black uppercase tracking-widest text-slate-400">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="log in notif_logs" :key="log.id" class="hover:bg-slate-50 transition">
                            <td class="p-4 font-black text-xs text-indigo-600 uppercase">{{ log.type }}</td>
                            <td class="p-4 font-bold text-sm text-slate-900">{{ log.recipient_phone || log.recipient_email }}</td>
                            <td class="p-4 text-sm text-slate-500 whitespace-nowrap overflow-hidden text-ellipsis max-w-[200px]">{{ log.message }}</td>
                            <td class="p-4">
                                <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest">Sent</span>
                            </td>
                            <td class="p-4 text-xs text-slate-400 font-medium whitespace-nowrap">{{ new Date(log.created_at).toLocaleString() }}</td>
                        </tr>
                        <tr v-if="notif_logs.length === 0">
                            <td colspan="5" class="p-10 text-center text-slate-400 font-bold italic">No notification history found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</template>

<style scoped>
/* Scoped overrides if needed, Tailwind handles most. */
</style>
