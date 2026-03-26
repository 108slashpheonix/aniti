<script setup>
import { ref, computed } from 'vue'
import { useForm, Head, Link } from '@inertiajs/vue3'

const props = defineProps({
    grades: Array,
    academicYears: Array,
})

const currentStep = ref(1)
const steps = [
    { number: 1, title: 'Student Info', icon: 'UserIcon' },
    { number: 2, title: 'Parent Info', icon: 'UsersIcon' },
    { number: 3, title: 'Academic Info', icon: 'AcademicCapIcon' },
    { number: 4, title: 'Review', icon: 'CheckCircleIcon' },
]

const form = useForm({
    applicant_name: '',
    date_of_birth: '',
    gender: 'male',
    grade_id: '',
    academic_year_id: props.academicYears[0]?.id || '',
    parent_name: '',
    parent_phone: '',
    parent_email: '',
    notes: '',
})

const nextStep = () => { if (currentStep.value < 4) currentStep.value++ }
const prevStep = () => { if (currentStep.value > 1) currentStep.value-- }

const submit = () => {
    form.post(route('sis.admissions.store'), {
        onSuccess: () => {
            // Success logic
        }
    })
}
</script>

<template>
    <Head title="New Admission Application" />

    <div class="min-h-screen bg-slate-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-10 text-center">
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Student Admission</h1>
                <p class="mt-2 text-lg text-slate-600">Complete the steps below to register a new application.</p>
            </div>

            <!-- Stepper -->
            <nav aria-label="Progress" class="mb-12">
                <ol role="list" class="flex items-center justify-center space-x-8">
                    <li v-for="step in steps" :key="step.number" class="relative">
                        <div class="flex items-center">
                            <span :class="[
                                currentStep >= step.number ? 'bg-indigo-600 text-white' : 'bg-white border-2 border-slate-300 text-slate-500',
                                'h-10 w-10 flex items-center justify-center rounded-full text-lg font-bold transition-all duration-300'
                            ]">
                                {{ step.number }}
                            </span>
                            <span v-if="step.number !== steps.length" :class="[
                                currentStep > step.number ? 'bg-indigo-600' : 'bg-slate-300',
                                'h-0.5 w-16 mx-2'
                            ]"></span>
                        </div>
                        <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 whitespace-nowrap text-xs font-bold uppercase tracking-wider text-slate-500">
                            {{ step.title }}
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Form Content -->
            <div class="bg-white rounded-3xl shadow-2xl shadow-indigo-100 overflow-hidden border border-slate-100">
                <div class="p-8 sm:p-12">
                    <form @submit.prevent="submit">
                        
                        <!-- Step 1: Student Information -->
                        <div v-show="currentStep === 1" class="space-y-8 animate-in fade-in slide-in-from-right-4">
                            <h2 class="text-2xl font-bold text-slate-800 border-b pb-4">Basic Information</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Student Full Name</label>
                                    <input v-model="form.applicant_name" type="text" class="w-full h-12 px-4 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition-all" placeholder="e.g. John Doe">
                                    <p v-if="form.errors.applicant_name" class="mt-1 text-xs text-rose-500 font-medium">{{ form.errors.applicant_name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Date of Birth</label>
                                    <input v-model="form.date_of_birth" type="date" class="w-full h-12 px-4 rounded-xl border-slate-200 focus:ring-4 focus:ring-indigo-50/50 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Gender</label>
                                    <div class="flex gap-4">
                                        <button type="button" @click="form.gender = 'male'" :class="form.gender === 'male' ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'bg-white border-slate-200 text-slate-500'" class="flex-1 py-3 border-2 rounded-xl font-bold transition-all">Male</button>
                                        <button type="button" @click="form.gender = 'female'" :class="form.gender === 'female' ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'bg-white border-slate-200 text-slate-500'" class="flex-1 py-3 border-2 rounded-xl font-bold transition-all">Female</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Parent Information -->
                        <div v-show="currentStep === 2" class="space-y-8 animate-in fade-in slide-in-from-right-4">
                            <h2 class="text-2xl font-bold text-slate-800 border-b pb-4">Guardian Details</h2>
                            <div class="grid grid-cols-1 gap-8">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Parent/Guardian Name</label>
                                    <input v-model="form.parent_name" type="text" class="w-full h-12 px-4 rounded-xl border-slate-200 focus:ring-4 focus:ring-indigo-50/50" placeholder="Full name of father or mother">
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Phone Number</label>
                                        <input v-model="form.parent_phone" type="tel" class="w-full h-12 px-4 rounded-xl border-slate-200 focus:ring-4 focus:ring-indigo-50/50" placeholder="+1 (555) 000-0000">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
                                        <input v-model="form.parent_email" type="email" class="w-full h-12 px-4 rounded-xl border-slate-200 focus:ring-4 focus:ring-indigo-50/50" placeholder="parent@example.com">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Academic Placement -->
                        <div v-show="currentStep === 3" class="space-y-8 animate-in fade-in slide-in-from-right-4">
                            <h2 class="text-2xl font-bold text-slate-800 border-b pb-4">Program Details</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Target Grade</label>
                                    <select v-model="form.grade_id" class="w-full h-12 px-4 rounded-xl border-slate-200 focus:ring-4 focus:ring-indigo-50/50">
                                        <option value="">Select a Grade</option>
                                        <option v-for="grade in grades" :key="grade.id" :value="grade.id">{{ grade.name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Academic Year</label>
                                    <select v-model="form.academic_year_id" class="w-full h-12 px-4 rounded-xl border-slate-200 focus:ring-4 focus:ring-indigo-50/50">
                                        <option v-for="year in academicYears" :key="year.id" :value="year.id">{{ year.name }}</option>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Additional Notes</label>
                                    <textarea v-model="form.notes" rows="4" class="w-full px-4 py-3 rounded-xl border-slate-200 focus:ring-4 focus:ring-indigo-50/50" placeholder="Any specific requirements or medical history?"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Review -->
                        <div v-show="currentStep === 4" class="space-y-8 animate-in fade-in slide-in-from-right-4">
                            <h2 class="text-2xl font-bold text-slate-800 border-b pb-4">Application Summary</h2>
                            <div class="bg-slate-50 p-6 rounded-2xl border-2 border-dashed border-slate-200 grid grid-cols-2 gap-y-4 text-sm">
                                <span class="text-slate-500">Applicant:</span> <span class="font-bold text-slate-800">{{ form.applicant_name }}</span>
                                <span class="text-slate-500">Grade:</span> <span class="font-bold text-slate-800">{{ grades.find(g => g.id === form.grade_id)?.name }}</span>
                                <span class="text-slate-500">Parent:</span> <span class="font-bold text-slate-800">{{ form.parent_name }}</span>
                                <span class="text-slate-500">Contact:</span> <span class="font-bold text-slate-800">{{ form.parent_phone }}</span>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="mt-12 flex justify-between">
                            <button v-if="currentStep > 1" type="button" @click="prevStep" class="px-8 py-3 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-all">Back</button>
                            <div v-else></div>

                            <button v-if="currentStep < 4" type="button" @click="nextStep" class="bg-indigo-600 text-white px-10 py-3 rounded-xl font-black shadow-xl shadow-indigo-200 hover:scale-105 transition-all">Next Stage</button>
                            <button v-else type="submit" :disabled="form.processing" class="bg-emerald-600 text-white px-10 py-3 rounded-xl font-black shadow-xl shadow-emerald-200 hover:scale-105 transition-all">
                                {{ form.processing ? 'Submitting...' : 'Register Application' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
