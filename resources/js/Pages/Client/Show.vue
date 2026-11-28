<script setup>
import CommentList from "@/Components/Comment/CommentList.vue";
import DataList from "@/Components/Show/DataList.vue";
import DisplayHeader from "@/Components/Show/DisplayHeader.vue";
import DisplaySection from "@/Components/Show/DisplaySection.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { CalendarIcon, ClockIcon } from "@heroicons/vue/16/solid/index.js";
import { Head, Link as InertiaLink } from "@inertiajs/vue3";

defineProps({
    client: {
        type: Object,
        required: true,
    },
    upcoming_appointments: {
        type: Object,
        required: true,
    },
    historic_appointments: {
        type: Object,
        required: true,
    },
    comments: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ client.data.name }}
                </h2>
                <InertiaLink
                    :href="route('clients.edit', client.data)"
                    class="bg-gradient-to-r from-pink-600 to-pink-700 hover:from-pink-500 hover:to-pink-600 text-pink-50 font-bold rounded-lg shadow-sm px-2 py-1"
                    >bewerken</InertiaLink
                >
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-7 gap-5">
                    <div class="card divide-y divide-gray-200 col-span-5">
                        <DisplaySection>
                            <DisplayHeader>Basisgegevens</DisplayHeader>
                            <DataList class="col-span-2" term="Voornaam">{{
                                client.data.first_name
                            }}</DataList>
                            <DataList class="col-span-2" term="Achternaam">{{
                                client.data.last_name
                            }}</DataList>
                            <DataList
                                class="col-span-2 col-start-1"
                                term="Geboortedatum"
                                >{{ client.data.birth_date_friendly }}</DataList
                            >
                            <DataList class="col-span-2" term="Geslacht">{{
                                client.data.gender_friendly
                            }}</DataList>
                        </DisplaySection>
                        <DisplaySection>
                            <DisplayHeader>Contactgegevens</DisplayHeader>
                            <DataList class="col-span-2" term="Emailadres">{{
                                client.data.email ?? "-"
                            }}</DataList>
                            <DataList class="col-span-2" term="Telefoon">{{
                                client.data.phone ?? "-"
                            }}</DataList>
                            <DataList
                                class="col-span-2 col-start-1"
                                term="Adres"
                                >{{ client.data.address ?? "-" }}</DataList
                            >
                            <DataList class="col-span-1" term="Postcode">{{
                                client.data.postal_code ?? "-"
                            }}</DataList>
                            <DataList class="col-span-2" term="Plaats">{{
                                client.data.city ?? "-"
                            }}</DataList>
                        </DisplaySection>
                        <DisplaySection>
                            <DisplayHeader>Bezigheden</DisplayHeader>
                            <DataList class="col-span-2" term="Beroep">{{
                                client.data.occupation ?? "Niet ingevuld"
                            }}</DataList>
                            <DataList class="col-span-2" term="Hoofdsport">{{
                                client.data.main_sport ?? "Niet ingevuld"
                            }}</DataList>
                        </DisplaySection>
                        <DisplaySection>
                            <DisplayHeader>Anamnese</DisplayHeader>
                            <DataList
                                class="col-span-full"
                                term="Sociale anamnese"
                            >
                                {{
                                    client.data.social_anamnesis ??
                                    "Niet ingevuld"
                                }}
                            </DataList>
                            <DataList
                                class="col-span-full"
                                term="Gezondheidssituatie"
                            >
                                {{
                                    client.data.health_conditions ??
                                    "Niet ingevuld"
                                }}
                            </DataList>
                            <DataList
                                class="col-span-full"
                                term="Sportbelasting"
                            >
                                {{
                                    client.data.sports_quantity ??
                                    "Niet ingevuld"
                                }}
                            </DataList>
                            <DataList
                                class="col-span-full"
                                term="Oude blessures"
                            >
                                {{
                                    client.data.old_injuries ?? "Niet ingevuld"
                                }}
                            </DataList>
                            <DataList
                                class="col-span-full"
                                term="Huidige blessures"
                            >
                                {{
                                    client.data.current_injuries ??
                                    "Niet ingevuld"
                                }}
                            </DataList>
                        </DisplaySection>
                    </div>
                    <div class="col-span-2">
                        <aside class="card">
                            <div
                                class="col-span-full px-4 grid md:gap-5 relative py-4"
                            >
                                <div
                                    class="flex col-span justify-between items-center"
                                >
                                    <DisplayHeader
                                        >Komende afspraken</DisplayHeader
                                    >
                                    <InertiaLink
                                        :href="
                                            route(
                                                'appointment.create',
                                                client.data,
                                            )
                                        "
                                        class="bg-gradient-to-r from-pink-600 to-pink-700 hover:from-pink-500 hover:to-pink-600 text-pink-50 font-bold rounded-sm shadow-sm px-1 py-0.5 text-sm"
                                        >nieuw</InertiaLink
                                    >
                                </div>
                                <div
                                    class="rounded-lg divide-y divide-gray-200 border border-gray-200 text-sm"
                                >
                                    <div
                                        v-for="appointment in upcoming_appointments.data"
                                        class="px-3 py-3"
                                    >
                                        <InertiaLink
                                            :href="
                                                route('appointment.show', {
                                                    client: client.data,
                                                    appointment: appointment,
                                                })
                                            "
                                            class="font-bold block"
                                            >{{
                                                appointment.type_friendly
                                            }}</InertiaLink
                                        >
                                        <div
                                            class="flex space-x-2 items-center"
                                        >
                                            <CalendarIcon
                                                class="size-3 text-gray-400"
                                            />
                                            <span
                                                >{{
                                                    appointment.date_friendly
                                                }}
                                                uur</span
                                            >
                                        </div>
                                        <div
                                            class="flex space-x-2 items-center"
                                        >
                                            <ClockIcon
                                                class="size-3 text-gray-400"
                                            />
                                            <span
                                                >{{
                                                    appointment.duration
                                                }}
                                                minuten</span
                                            >
                                        </div>
                                    </div>
                                    <div
                                        v-if="
                                            upcoming_appointments.data
                                                .length === 0
                                        "
                                        class="py-3 px-2"
                                    >
                                        Geen afspraken gemaakt
                                    </div>
                                </div>
                            </div>
                            <div
                                class="col-span-full px-4 grid md:gap-5 relative py-4 mt-5"
                            >
                                <div
                                    class="flex col-span justify-between items-center"
                                >
                                    <DisplayHeader
                                        >Eerdere afspraken</DisplayHeader
                                    >
                                </div>
                                <div
                                    class="rounded-lg divide-y divide-gray-200 border border-gray-200 text-sm"
                                >
                                    <div
                                        v-for="appointment in historic_appointments.data"
                                        class="px-3 py-3"
                                    >
                                        <InertiaLink
                                            :href="
                                                route('appointment.show', {
                                                    client: client.data,
                                                    appointment: appointment,
                                                })
                                            "
                                            class="font-bold block"
                                            >{{
                                                appointment.type_friendly
                                            }}</InertiaLink
                                        >
                                        <div
                                            class="flex space-x-2 items-center"
                                        >
                                            <CalendarIcon
                                                class="size-3 text-gray-400"
                                            />
                                            <span
                                                >{{
                                                    appointment.date_friendly
                                                }}
                                                uur</span
                                            >
                                        </div>
                                        <div
                                            class="flex space-x-2 items-center"
                                        >
                                            <ClockIcon
                                                class="size-3 text-gray-400"
                                            />
                                            <span
                                                >{{
                                                    appointment.duration
                                                }}
                                                minuten</span
                                            >
                                        </div>
                                    </div>
                                    <div
                                        v-if="
                                            historic_appointments.data
                                                .length === 0
                                        "
                                        class="py-3 px-2"
                                    >
                                        Geen afspraken gemaakt
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
                <div class="pt-4 grid-cols-7 grid">
                    <CommentList
                        class="col-span-5"
                        :comments="comments.data"
                        :client
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
