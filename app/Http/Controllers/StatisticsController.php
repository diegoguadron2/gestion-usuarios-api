<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    /**
     * Obtener estadísticas de usuarios registrados por día
     */
    public function daily(Request $request)
    {
        try {
            $stats = User::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as user_count')
                )
                ->where('created_at', '>=', now()->subDays(30)) // Últimos 30 días
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Estadísticas diarias obtenidas exitosamente',
                'data' => [
                    'period' => 'daily',
                    'total_days' => $stats->count(),
                    'stats' => $stats
                ]
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener las estadísticas diarias'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener estadísticas de usuarios registrados por semana
     */
    public function weekly(Request $request)
    {
        try {
            $stats = User::select(
                    DB::raw('YEAR(created_at) as year'),
                    DB::raw('WEEK(created_at) as week'),
                    DB::raw('COUNT(*) as user_count')
                )
                ->where('created_at', '>=', now()->subWeeks(12)) // Últimas 12 semanas
                ->groupBy('year', 'week')
                ->orderBy('year', 'desc')
                ->orderBy('week', 'desc')
                ->get();

            // Formatear la respuesta para incluir fechas de inicio y fin de semana
            $formattedStats = $stats->map(function ($item) {
                $startDate = date('Y-m-d', strtotime($item->year . 'W' . str_pad($item->week, 2, '0', STR_PAD_LEFT)));
                $endDate = date('Y-m-d', strtotime($startDate . ' +6 days'));
                
                return [
                    'year' => $item->year,
                    'week' => $item->week,
                    'period' => $startDate . ' a ' . $endDate,
                    'user_count' => $item->user_count
                ];
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Estadísticas semanales obtenidas exitosamente',
                'data' => [
                    'period' => 'weekly',
                    'total_weeks' => $stats->count(),
                    'stats' => $formattedStats
                ]
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener las estadísticas semanales'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener estadísticas de usuarios registrados por mes
     */
    public function monthly(Request $request)
    {
        try {
            $stats = User::select(
                    DB::raw('YEAR(created_at) as year'),
                    DB::raw('MONTH(created_at) as month'),
                    DB::raw('COUNT(*) as user_count')
                )
                ->where('created_at', '>=', now()->subMonths(12)) // Últimos 12 meses
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();

            // Formatear la respuesta para incluir nombre del mes
            $formattedStats = $stats->map(function ($item) {
                $monthName = date('F', mktime(0, 0, 0, $item->month, 1));
                
                return [
                    'year' => $item->year,
                    'month' => $item->month,
                    'month_name' => $monthName,
                    'period' => $monthName . ' ' . $item->year,
                    'user_count' => $item->user_count
                ];
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Estadísticas mensuales obtenidas exitosamente',
                'data' => [
                    'period' => 'monthly',
                    'total_months' => $stats->count(),
                    'stats' => $formattedStats
                ]
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener las estadísticas mensuales'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener resumen general de estadísticas
     */
    public function summary(Request $request)
    {
        try {
            $totalUsers = User::count();
            $todayUsers = User::whereDate('created_at', today())->count();
            $weekUsers = User::where('created_at', '>=', now()->startOfWeek())->count();
            $monthUsers = User::where('created_at', '>=', now()->startOfMonth())->count();

            return response()->json([
                'status' => 'success',
                'message' => 'Resumen de estadísticas obtenido exitosamente',
                'data' => [
                    'total_users' => $totalUsers,
                    'today_registrations' => $todayUsers,
                    'this_week_registrations' => $weekUsers,
                    'this_month_registrations' => $monthUsers,
                    'last_updated' => now()
                ]
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener el resumen de estadísticas'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}