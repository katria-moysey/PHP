<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    member:      Object,
    attendances: Object,
});
</script>

<template>
    <AppLayout>
        <Head :title="'Член клубу: ' + member.name" />

        <div class="p-6 space-y-6 max-w-3xl">

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ member.name }}</h1>
                    <p class="text-gray-500 text-sm">{{ member.sport?.name }}</p>
                </div>
                <Link :href="route('members.edit', member.id)"
                      class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                    ✏️ Редагувати
                </Link>
            </div>

            <!-- Деталі -->
            <div class="bg-white rounded-xl shadow p-6 grid grid-cols-2 gap-x-8 gap-y-3 text-sm">
                <div>
                    <span class="font-semibold text-gray-600">Email:</span>
                    <span class="ml-2">{{ member.email }}</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Вік:</span>
                    <span class="ml-2">{{ member.age ?? '—' }}</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Телефон:</span>
                    <span class="ml-2">{{ member.phone ?? '—' }}</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Вступ:</span>
                    <span class="ml-2">{{ member.joined_at ?? '—' }}</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Статус:</span>
                    <span :class="[
                        'ml-2 px-2 py-0.5 rounded-full text-xs font-semibold',
                        member.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'
                    ]">
                        {{ member.is_active ? 'Активний' : 'Неактивний' }}
                    </span>
                </div>
            </div>

            <!-- Відвідування -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold mb-4">
                    Відвідування
                    <span class="text-sm font-normal text-gray-400">(всього: {{ attendances.total }})</span>
                </h2>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-2 text-left">Тренування</th>
                            <th class="p-2 text-left">Спорт</th>
                            <th class="p-2 text-left">Дата</th>
                            <th class="p-2 text-center">Присутній</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="a in attendances.data" :key="a.id" class="border-t">
                            <td class="p-2">{{ a.schedule?.location ?? 'Тренування' }}</td>
                            <td class="p-2">{{ a.schedule?.sport?.name ?? '—' }}</td>
                            <td class="p-2">{{ new Date(a.created_at).toLocaleDateString('uk-UA') }}</td>
                            <td class="p-2 text-center">
                                <span :class="a.attended ? 'text-green-600 font-bold' : 'text-gray-300'">
                                    {{ a.attended ? '✓' : '✗' }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="!attendances.data.length">
                            <td colspan="4" class="p-4 text-center text-gray-400">Відвідувань ще немає</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Link :href="route('members.index')" class="text-indigo-600 hover:underline text-sm">
                ← Назад до списку
            </Link>
        </div>
    </AppLayout>
</template>
