<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentSchedules: Array,
});

const page = usePage();
</script>

<template>
    <AppLayout>
        <Head title="Dashboard — Спортивний клуб" />

        <div class="p-6 space-y-6">
            <!-- Flash-повідомлення -->
            <div v-if="page.props.flash?.success"
                 class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                {{ page.props.flash.success }}
            </div>

            <h1 class="text-3xl font-bold text-gray-800">Панель керування</h1>

            <!-- Статистика -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div v-for="(value, key) in stats" :key="key"
                     class="bg-white rounded-xl shadow p-4 text-center">
                    <div class="text-2xl font-bold text-indigo-600">{{ value }}</div>
                    <div class="text-xs text-gray-500 mt-1 capitalize">
                        {{ key.replace(/_/g, ' ') }}
                    </div>
                </div>
            </div>

            <!-- Найближчі тренування -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Найближчі тренування</h2>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3 text-left text-gray-600">Спорт</th>
                            <th class="p-3 text-left text-gray-600">Тренер</th>
                            <th class="p-3 text-left text-gray-600">Час</th>
                            <th class="p-3 text-left text-gray-600">Місце</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in recentSchedules" :key="s.id" class="border-t hover:bg-gray-50">
                            <td class="p-3 font-medium">{{ s.sport?.name }}</td>
                            <td class="p-3">{{ s.coach?.name }}</td>
                            <td class="p-3">{{ new Date(s.start_time).toLocaleString('uk-UA') }}</td>
                            <td class="p-3 text-gray-500">{{ s.location ?? '—' }}</td>
                        </tr>
                        <tr v-if="!recentSchedules?.length">
                            <td colspan="4" class="p-4 text-center text-gray-400">Тренувань ще немає</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Навігація -->
            <div class="flex flex-wrap gap-3">
                <Link :href="route('members.index')"
                      class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition">
                    👥 Члени клубу
                </Link>
                <Link :href="route('schedules.index')"
                      class="bg-teal-600 text-white px-5 py-2 rounded-lg hover:bg-teal-700 transition">
                    📅 Розклад тренувань
                </Link>
                <Link :href="route('members.create')"
                      class="bg-white border border-indigo-300 text-indigo-700 px-5 py-2 rounded-lg hover:bg-indigo-50 transition">
                    + Новий член
                </Link>
                <Link :href="route('schedules.create')"
                      class="bg-white border border-teal-300 text-teal-700 px-5 py-2 rounded-lg hover:bg-teal-50 transition">
                    + Нове тренування
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
