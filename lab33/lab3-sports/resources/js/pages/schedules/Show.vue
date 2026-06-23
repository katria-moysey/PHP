<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    schedule: Object,
});

const page = usePage();

// Форма запису відвідування (useForm — автоматичні помилки + processing)
const form = useForm({
    member_id: '',
    attended:  true,
    notes:     '',
});

const submitAttendance = () => {
    form.post(route('schedules.attendance', props.schedule.id), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppLayout>
        <Head :title="'Тренування: ' + (schedule.sport?.name ?? 'Деталі')" />

        <div class="p-6 max-w-3xl space-y-6">

            <!-- Flash -->
            <div v-if="page.props.flash?.success"
                 class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                {{ page.props.flash.success }}
            </div>
            <div v-if="page.props.flash?.error"
                 class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                {{ page.props.flash.error }}
            </div>

            <!-- Заголовок -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ schedule.sport?.name }}</h1>
                    <p class="text-gray-500 text-sm">Тренер: {{ schedule.coach?.name }}</p>
                </div>
                <Link :href="route('schedules.edit', schedule.id)"
                      class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                    ✏️ Редагувати
                </Link>
            </div>

            <!-- Деталі тренування -->
            <div class="bg-white rounded-xl shadow p-6 grid grid-cols-2 gap-x-8 gap-y-3 text-sm">
                <div>
                    <span class="font-semibold text-gray-600">Час початку:</span>
                    <span class="ml-2">{{ new Date(schedule.start_time).toLocaleString('uk-UA') }}</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Тривалість:</span>
                    <span class="ml-2">{{ schedule.duration_minutes }} хв</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Місце:</span>
                    <span class="ml-2">{{ schedule.location ?? '—' }}</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Учасників:</span>
                    <span :class="[
                        'ml-2 px-2 py-0.5 rounded-full text-xs font-semibold',
                        schedule.attendances?.length >= schedule.max_participants
                            ? 'bg-red-100 text-red-600'
                            : 'bg-green-100 text-green-700'
                    ]">
                        {{ schedule.attendances?.length ?? 0 }} / {{ schedule.max_participants }}
                    </span>
                </div>
            </div>

            <!-- Форма запису відвідування -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Записати відвідування</h2>
                <p class="text-xs text-gray-400 mb-3">
                    Перед записом middleware <code>EnsureMembershipActive</code> перевіряє статус члена клубу.
                </p>

                <form @submit.prevent="submitAttendance" class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            ID члена клубу <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.member_id" type="number" min="1"
                               placeholder="Введіть ID учасника"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                        <p v-if="form.errors.member_id" class="text-red-500 text-xs mt-1">{{ form.errors.member_id }}</p>
                        <p v-if="form.errors.membership" class="text-red-500 text-xs mt-1">{{ form.errors.membership }}</p>
                    </div>

                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <input v-model="form.attended" type="checkbox" id="attended"
                               class="w-4 h-4 text-teal-600 rounded" />
                        <label for="attended" class="text-sm font-medium text-gray-700">Присутній на тренуванні</label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Примітки</label>
                        <input v-model="form.notes" type="text" placeholder="Необов'язково..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                    </div>

                    <div class="bg-teal-50 border border-teal-100 rounded-lg p-3 text-xs text-teal-600">
                        ℹ️ Після запису автоматично запустяться:<br>
                        • <strong>Event</strong> AttendanceRecorded → LogAttendance (sync) + SendAttendanceNotification (async queue)<br>
                        • <strong>Job</strong> CalculateWeeklyStats (queue, затримка 1 хв)
                    </div>

                    <button type="submit" :disabled="form.processing"
                            class="bg-teal-600 text-white px-6 py-2 rounded-lg hover:bg-teal-700 transition disabled:opacity-50">
                        {{ form.processing ? 'Збереження...' : '✓ Записати відвідування' }}
                    </button>
                </form>
            </div>

            <!-- Список відвідувачів -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold mb-4">
                    Відвідувачі
                    <span class="text-sm font-normal text-gray-400">
                        ({{ schedule.attendances?.length ?? 0 }})
                    </span>
                </h2>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-2 text-left">Ім'я</th>
                            <th class="p-2 text-center">Присутній</th>
                            <th class="p-2 text-left">Примітки</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="a in schedule.attendances" :key="a.id" class="border-t hover:bg-gray-50">
                            <td class="p-2 font-medium">{{ a.member?.name ?? '—' }}</td>
                            <td class="p-2 text-center">
                                <span :class="a.attended ? 'text-green-600 font-bold' : 'text-gray-300'">
                                    {{ a.attended ? '✓' : '✗' }}
                                </span>
                            </td>
                            <td class="p-2 text-gray-500">{{ a.notes ?? '—' }}</td>
                        </tr>
                        <tr v-if="!schedule.attendances?.length">
                            <td colspan="3" class="p-4 text-center text-gray-400">Відвідувачів ще немає</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Link :href="route('schedules.index')" class="text-teal-600 hover:underline text-sm inline-block">
                ← Назад до розкладу
            </Link>
        </div>
    </AppLayout>
</template>
