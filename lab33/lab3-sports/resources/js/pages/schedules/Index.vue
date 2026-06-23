<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps({ schedules: Object });
const page = usePage();
</script>

<template>
    <AppLayout>
        <Head title="Розклад тренувань" />

        <div class="p-6 space-y-4">
            <div v-if="page.props.flash?.success"
                 class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                {{ page.props.flash.success }}
            </div>

            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800">Розклад тренувань</h1>
                <Link :href="route('schedules.create')"
                      class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
                    + Нове тренування
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-3 text-left">Спорт</th>
                            <th class="p-3 text-left">Тренер</th>
                            <th class="p-3 text-left">Час початку</th>
                            <th class="p-3 text-left">Тривалість</th>
                            <th class="p-3 text-left">Місце</th>
                            <th class="p-3 text-center">Учасники</th>
                            <th class="p-3 text-left">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in schedules.data" :key="s.id"
                            class="border-t hover:bg-gray-50 transition">
                            <td class="p-3 font-medium">{{ s.sport?.name }}</td>
                            <td class="p-3">{{ s.coach?.name }}</td>
                            <td class="p-3">{{ new Date(s.start_time).toLocaleString('uk-UA') }}</td>
                            <td class="p-3">{{ s.duration_minutes }} хв</td>
                            <td class="p-3 text-gray-500">{{ s.location ?? '—' }}</td>
                            <td class="p-3 text-center">
                                <span :class="[
                                    'px-2 py-0.5 rounded-full text-xs font-semibold',
                                    s.attendances_count >= s.max_participants
                                        ? 'bg-red-100 text-red-600'
                                        : 'bg-green-100 text-green-700'
                                ]">
                                    {{ s.attendances_count }} / {{ s.max_participants }}
                                </span>
                            </td>
                            <td class="p-3">
                                <Link :href="route('schedules.show', s.id)"
                                      class="text-teal-600 hover:underline mr-3">Деталі</Link>
                                <Link :href="route('schedules.edit', s.id)"
                                      class="text-yellow-600 hover:underline">Ред.</Link>
                            </td>
                        </tr>
                        <tr v-if="!schedules.data.length">
                            <td colspan="7" class="p-6 text-center text-gray-400">
                                Тренувань ще немає
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Пагінація -->
            <div class="flex flex-wrap gap-2">
                <Link
                    v-for="link in schedules.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    v-html="link.label"
                    :class="[
                        'px-3 py-1 rounded border text-sm transition',
                        link.active
                            ? 'bg-teal-600 text-white border-teal-600'
                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100',
                        !link.url ? 'opacity-40 pointer-events-none' : '',
                    ]"
                />
            </div>
        </div>
    </AppLayout>
</template>
