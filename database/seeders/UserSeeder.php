<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Administrador', 'email' => 'admin@salinacruz.test', 'password' => '12345678', 'rol' => 'admin']);
        User::create(['name' => 'Ventanilla Oficialía', 'email' => 'ventanilla@salinacruz.test', 'password' => '12345678', 'rol' => 'ventanilla']);

        // [nombre, correo, área a la que pertenece]
        $personal = [
            ['Daniel Méndez Sosa', 'presidente@salinacruz.test', 'Presidencia Municipal'],
            ['Rocío Gómez Ortega', 'sindicatura.hacendaria@salinacruz.test', 'Sindicatura Procuradora y Hacendaria'],
            ['Sergio Peña Aburto', 'sindicatura.gobernacion@salinacruz.test', 'Sindicatura de Gobernación y Reglamentos'],
            ['Suyin Yokebed Mata Arenas', 'regiduria.hacienda@salinacruz.test', 'Regiduría de Hacienda'],
            ['Adela Moreno Mendoza', 'regiduria.obras@salinacruz.test', 'Regiduría de Obras Públicas, Urbanas e Interoceánicas'],
            ['Eleazar Mijangos Espinosa', 'regiduria.salud@salinacruz.test', 'Regiduría de Salud'],
            ['Lidia Genoveva Martínez González', 'regiduria.agencias@salinacruz.test', 'Regiduría de Agencias, Barrios y Colonias'],
            ['José Ain Sarmiento Nafate', 'regiduria.educacion@salinacruz.test', 'Regiduría de Educación, Deporte y Fomento Turístico'],
            ['Lizet Ordaz Ríos', 'regiduria.ecologia@salinacruz.test', 'Regiduría de Ecología y Medio Ambiente'],
            ['Juana Beatriz Velasco Salazar', 'regiduria.patrimonio@salinacruz.test', 'Regiduría de Patrimonio Inmaterial'],
            ['Tareck León Maciel', 'regiduria.parques@salinacruz.test', 'Regiduría de Parques y Jardines'],
            ['Diana Ramos López', 'regiduria.equidad@salinacruz.test', 'Regiduría de Equidad y Género'],
            ['Salvador García Ramos', 'regiduria.aguas@salinacruz.test', 'Regiduría de Aguas Residuales y Alcantarillado'],
            ['Lourdes Monserrat Rodríguez Benítez', 'secretaria.municipal@salinacruz.test', 'Secretaría Municipal'],
            ['Luis López Vásquez', 'tesoreria@salinacruz.test', 'Tesorería Municipal'],
            ['Emma Adriana Mérida Salinas', 'dif@salinacruz.test', 'Presidencia Honoraria del Sistema Municipal DIF'],
            ['Cibeles Chiñas de la Cruz', 'gobierno@salinacruz.test', 'Secretaría de Gobierno'],
            ['José Alfredo Jiménez Gómez', 'relaciones@salinacruz.test', 'Secretaría de Relaciones Institucionales y Proyectos Estratégicos'],
            ['Jonathan García Juárez', 'obras@salinacruz.test', 'Secretaría de Obras Públicas y Desarrollo Urbano'],
            ['Santiago Pérez Díaz', 'fomento@salinacruz.test', 'Secretaría de Desarrollo y Fomento Económico'],
            ['José Luis Jiménez Pacheco', 'vialidad@salinacruz.test', 'Secretaría de Vialidad y Transporte Municipal'],
            ['Carmen Leticia Estrada Larios', 'jefatura.presidencia@salinacruz.test', 'Jefatura de Oficina de Presidencia'],
            ['Eloy Osuna Valdez', 'seguridad@salinacruz.test', 'Comisaría de Seguridad Pública Municipal'],
            ['Ibis Gilberto Orozco González', 'contraloria@salinacruz.test', 'Contraloría Municipal'],
            ['Manuel Mendoza Morales', 'rh@salinacruz.test', 'Dirección de Recursos Humanos'],
        ];

        foreach ($personal as [$nombre, $correo, $area]) {
            User::create([
                'name' => $nombre,
                'email' => $correo,
                'password' => '12345678',
                'rol' => 'area',
                'area_id' => Area::where('nombre', $area)->value('id'),
            ]);
        }
    }
}