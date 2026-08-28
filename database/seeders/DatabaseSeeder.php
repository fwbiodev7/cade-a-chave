<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (Admin / Vice-Diretoria & Teachers)
        $admin = User::firstOrCreate(
            ['email' => 'admin@escola.edu.br'],
            [
                'name' => 'Vice-Diretoria (Coordenação)',
                'password' => Hash::make('senha123'),
                'role' => 'admin',
                'phone' => '(11) 98765-4321',
            ]
        );

        $profRenan = User::firstOrCreate(
            ['email' => 'prof.renan@escola.edu.br'],
            [
                'name' => 'Prof. Renan Silveira',
                'password' => Hash::make('senha123'),
                'role' => 'teacher',
                'phone' => '(11) 99123-4567',
            ]
        );

        $profMaria = User::firstOrCreate(
            ['email' => 'prof.maria@escola.edu.br'],
            [
                'name' => 'Profª. Maria Souza',
                'password' => Hash::make('senha123'),
                'role' => 'teacher',
                'phone' => '(11) 99234-5678',
            ]
        );

        $profCarlos = User::firstOrCreate(
            ['email' => 'prof.carlos@escola.edu.br'],
            [
                'name' => 'Prof. Carlos Eduardo',
                'password' => Hash::make('senha123'),
                'role' => 'teacher',
                'phone' => '(11) 99345-6789',
            ]
        );

        $profFernanda = User::firstOrCreate(
            ['email' => 'prof.fernanda@escola.edu.br'],
            [
                'name' => 'Profª. Fernanda Lima',
                'password' => Hash::make('senha123'),
                'role' => 'teacher',
                'phone' => '(11) 99456-7890',
            ]
        );

        $profLucas = User::firstOrCreate(
            ['email' => 'prof.lucas@escola.edu.br'],
            [
                'name' => 'Prof. Lucas Rocha',
                'password' => Hash::make('senha123'),
                'role' => 'teacher',
                'phone' => '(11) 99567-8901',
            ]
        );

        // 2. Seed 12 Rooms (Chaves 1 a 12)
        $roomsData = [
            ['number' => 1, 'name' => 'Sala 01 - Bloco A', 'description' => '1º Andar / Projetor Epson PowerLite X49', 'projector_model' => 'Epson X49 (HDMI/VGA)'],
            ['number' => 2, 'name' => 'Sala 02 - Bloco A', 'description' => '1º Andar / Projetor BenQ MW560 HD', 'projector_model' => 'BenQ MW560 (HDMI)'],
            ['number' => 3, 'name' => 'Sala 03 - Bloco A', 'description' => '1º Andar / Projetor Epson Laser L520U', 'projector_model' => 'Epson L520U (Wireless/HDMI)'],
            ['number' => 4, 'name' => 'Sala 04 - Bloco A', 'description' => '1º Andar / Projetor ViewSonic PA503W', 'projector_model' => 'ViewSonic PA503W (HDMI)'],
            ['number' => 5, 'name' => 'Sala 05 - Bloco B', 'description' => '2º Andar / Projetor Optoma HD146X', 'projector_model' => 'Optoma HD146X (Full HD)'],
            ['number' => 6, 'name' => 'Sala 06 - Bloco B', 'description' => '2º Andar / Projetor Epson PowerLite E20', 'projector_model' => 'Epson E20 (HDMI)'],
            ['number' => 7, 'name' => 'Sala 07 - Bloco B', 'description' => '2º Andar / Projetor Epson Interativo EB-685Wi', 'projector_model' => 'Epson Interativo EB-685Wi'],
            ['number' => 8, 'name' => 'Sala 08 - Bloco B', 'description' => '2º Andar / Projetor BenQ MX535', 'projector_model' => 'BenQ MX535 (HDMI/VGA)'],
            ['number' => 9, 'name' => 'Sala 09 - Bloco C', 'description' => 'Laboratório de Ciências / Projetor Epson W49', 'projector_model' => 'Epson W49 (HDMI/Som)'],
            ['number' => 10, 'name' => 'Sala 10 - Bloco C', 'description' => 'Laboratório de Informática / Projetor Dell 1510X', 'projector_model' => 'Dell 1510X (HDMI)'],
            ['number' => 11, 'name' => 'Sala 11 - Bloco C', 'description' => 'Auditório Pequeno / Projetor Panasonic PT-VX610', 'projector_model' => 'Panasonic PT-VX610 (5500 Lumens)'],
            ['number' => 12, 'name' => 'Sala 12 - Bloco C', 'description' => 'Sala Multiuso & Vídeo / Projetor Epson Laser FH52', 'projector_model' => 'Epson FH52 Full HD'],
        ];

        $rooms = [];
        foreach ($roomsData as $r) {
            $rooms[$r['number']] = Room::updateOrCreate(['number' => $r['number']], $r);
        }

        // 3. Seed 13 Time Slots (50 minutes each with morning, lunch, afternoon, and night intervals)
        $timeSlotsData = [
            ['period_number' => 1, 'label' => '1º Horário (07:00 - 07:50)', 'start_time' => '07:00:00', 'end_time' => '07:50:00', 'shift' => 'Manhã'],
            ['period_number' => 2, 'label' => '2º Horário (07:50 - 08:40)', 'start_time' => '07:50:00', 'end_time' => '08:40:00', 'shift' => 'Manhã'],
            ['period_number' => 3, 'label' => '3º Horário (08:40 - 09:30)', 'start_time' => '08:40:00', 'end_time' => '09:30:00', 'shift' => 'Manhã'],
            ['period_number' => 4, 'label' => '4º Horário (09:50 - 10:40)', 'start_time' => '09:50:00', 'end_time' => '10:40:00', 'shift' => 'Manhã'],
            ['period_number' => 5, 'label' => '5º Horário (10:40 - 11:30)', 'start_time' => '10:40:00', 'end_time' => '11:30:00', 'shift' => 'Manhã'],
            ['period_number' => 6, 'label' => '6º Horário (12:30 - 13:20)', 'start_time' => '12:30:00', 'end_time' => '13:20:00', 'shift' => 'Tarde'],
            ['period_number' => 7, 'label' => '7º Horário (13:20 - 14:10)', 'start_time' => '13:20:00', 'end_time' => '14:10:00', 'shift' => 'Tarde'],
            ['period_number' => 8, 'label' => '8º Horário (14:10 - 15:00)', 'start_time' => '14:10:00', 'end_time' => '15:00:00', 'shift' => 'Tarde'],
            ['period_number' => 9, 'label' => '9º Horário (15:20 - 16:10)', 'start_time' => '15:20:00', 'end_time' => '16:10:00', 'shift' => 'Tarde'],
            ['period_number' => 10, 'label' => '10º Horário (18:30 - 19:20)', 'start_time' => '18:30:00', 'end_time' => '19:20:00', 'shift' => 'Noite'],
            ['period_number' => 11, 'label' => '11º Horário (19:20 - 20:10)', 'start_time' => '19:20:00', 'end_time' => '20:10:00', 'shift' => 'Noite'],
            ['period_number' => 12, 'label' => '12º Horário (20:25 - 21:15)', 'start_time' => '20:25:00', 'end_time' => '21:15:00', 'shift' => 'Noite'],
            ['period_number' => 13, 'label' => '13º Horário (21:15 - 22:05)', 'start_time' => '21:15:00', 'end_time' => '22:05:00', 'shift' => 'Noite'],
        ];

        $timeSlots = [];
        foreach ($timeSlotsData as $slot) {
            $timeSlots[$slot['period_number']] = TimeSlot::updateOrCreate(['period_number' => $slot['period_number']], $slot);
        }

        // 4. Create sample realistic reservations for TODAY
        $today = Carbon::today()->format('Y-m-d');

        // Reservation 1: Chave 07 - EM USO com Prof. Renan (2º e 3º horários)
        $res1 = Reservation::create([
            'user_id' => $profRenan->id,
            'room_id' => $rooms[7]->id,
            'date' => $today,
            'status' => 'in_use',
            'picked_up_at' => Carbon::now()->subMinutes(45),
            'purpose' => 'Geografia - Geopolítica e Mapas Digitais (9º Ano A/B)',
            'admin_notes' => 'Chave entregue pela vice-direção.',
        ]);
        $res1->timeSlots()->sync([$timeSlots[2]->id, $timeSlots[3]->id]);

        // Reservation 2: Chave 03 - Aprovada para Profª. Maria (4º e 5º horários)
        $res2 = Reservation::create([
            'user_id' => $profMaria->id,
            'room_id' => $rooms[3]->id,
            'date' => $today,
            'status' => 'approved',
            'purpose' => 'Biologia - Apresentação sobre Genética e DNA (3º EM)',
            'admin_notes' => 'Autorizado.',
        ]);
        $res2->timeSlots()->sync([$timeSlots[4]->id, $timeSlots[5]->id]);

        // Reservation 3: Chave 01 - Já Devolvida por Prof. Carlos (1º horário)
        $res3 = Reservation::create([
            'user_id' => $profCarlos->id,
            'room_id' => $rooms[1]->id,
            'date' => $today,
            'status' => 'returned',
            'picked_up_at' => Carbon::today()->setTime(6, 55),
            'returned_at' => Carbon::today()->setTime(7, 52),
            'purpose' => 'História - Revolução Industrial (2º EM)',
            'admin_notes' => 'Devolvida em perfeito estado.',
        ]);
        $res3->timeSlots()->sync([$timeSlots[1]->id]);

        // Reservation 4: Chave 10 - Pendente de aprovação por Profª. Fernanda (6º horário)
        $res4 = Reservation::create([
            'user_id' => $profFernanda->id,
            'room_id' => $rooms[10]->id,
            'date' => $today,
            'status' => 'pending',
            'purpose' => 'Informática Aplicada - Robótica Educacional (1º EM)',
        ]);
        $res4->timeSlots()->sync([$timeSlots[6]->id]);

        // Reservation 5: Chave 05 - Em uso por Prof. Lucas (7º e 8º horários)
        $res5 = Reservation::create([
            'user_id' => $profLucas->id,
            'room_id' => $rooms[5]->id,
            'date' => $today,
            'status' => 'in_use',
            'picked_up_at' => Carbon::now()->subMinutes(15),
            'purpose' => 'Física - Eletromagnetismo e Circuitos (3º EM)',
            'admin_notes' => 'Retirada na portaria central.',
        ]);
        $res5->timeSlots()->sync([$timeSlots[7]->id, $timeSlots[8]->id]);
    }
}
