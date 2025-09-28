<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaccion;
use App\Models\GoogleAccount;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        // Obtener el ID de la cuenta de Google del usuario autenticado
        $userGoogleAccountId = $this->getUserGoogleAccountId();
        
        // Obtener métricas de transacciones filtradas por usuario
        $metrics = $this->getTransactionMetrics($userGoogleAccountId);
        
        // Obtener datos para los gráficos filtrados por usuario
        $chartData = $this->getChartData($userGoogleAccountId);
        
        // Obtener datos para el gráfico 3 (por defecto mes) filtrados por usuario
        $chartThreeData = $this->getChartThreeDataByPeriod('mes', $userGoogleAccountId);
        
        return view('home.index', compact('metrics', 'chartData', 'chartThreeData'));
    }
    
    /**
     * Obtener el ID de la cuenta de Google del usuario autenticado
     */
    private function getUserGoogleAccountId()
    {
        $user = Auth::user();
        
        if (!$user || !$user->google_id) {
            return null;
        }
        
        $googleAccount = GoogleAccount::where('google_id', $user->google_id)->first();
        
        return $googleAccount ? $googleAccount->id : null;
    }
    
    private function getTransactionMetrics($userGoogleAccountId = null)
    {
        // Base query con filtro por usuario si está disponible
        $baseQuery = Transaccion::query();
        if ($userGoogleAccountId) {
            $baseQuery->where('google_account_id', $userGoogleAccountId);
        }
        
        // Transacciones de hoy
        $today = Carbon::today();
        $transactionsToday = (clone $baseQuery)->whereDate('created_at', $today);
        $transactionsTodayCount = $transactionsToday->count();
        $transactionsTodayAmount = $transactionsToday->sum('monto');
        
        // Transacciones de esta semana (lunes a domingo)
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $transactionsThisWeek = (clone $baseQuery)->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
        $transactionsThisWeekCount = $transactionsThisWeek->count();
        $transactionsThisWeekAmount = $transactionsThisWeek->sum('monto');
        
        // Transacciones de la semana pasada para comparar
        $lastWeekStart = Carbon::now()->subWeek()->startOfWeek();
        $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek();
        $transactionsLastWeek = (clone $baseQuery)->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd]);
        $transactionsLastWeekCount = $transactionsLastWeek->count();
        $transactionsLastWeekAmount = $transactionsLastWeek->sum('monto');
        
        // Calcular porcentaje de cambio semanal (basado en cantidad)
        $weeklyChange = 0;
        if ($transactionsLastWeekCount > 0) {
            $weeklyChange = (($transactionsThisWeekCount - $transactionsLastWeekCount) / $transactionsLastWeekCount) * 100;
        } elseif ($transactionsThisWeekCount > 0) {
            $weeklyChange = 100; // Si no había transacciones la semana pasada pero sí esta semana
        }
        
        // Transacciones de ayer para comparar
        $yesterday = Carbon::yesterday();
        $transactionsYesterday = Transaccion::whereDate('created_at', $yesterday);
        $transactionsYesterdayCount = $transactionsYesterday->count();
        $transactionsYesterdayAmount = $transactionsYesterday->sum('monto');
        
        // Calcular porcentaje de cambio diario (basado en cantidad)
        $dailyChange = 0;
        if ($transactionsYesterdayCount > 0) {
            $dailyChange = (($transactionsTodayCount - $transactionsYesterdayCount) / $transactionsYesterdayCount) * 100;
        } elseif ($transactionsTodayCount > 0) {
            $dailyChange = 100; // Si no había transacciones ayer pero sí hoy
        }
        
        return [
            'daily' => [
                'count' => $transactionsTodayCount,
                'amount' => $transactionsTodayAmount,
                'change' => round($dailyChange, 2),
                'is_positive' => $dailyChange >= 0
            ],
            'weekly' => [
                'count' => $transactionsThisWeekCount,
                'amount' => $transactionsThisWeekAmount,
                'change' => round($weeklyChange, 2),
                'is_positive' => $weeklyChange >= 0
            ]
        ];
    }
    
    private function getChartData($userGoogleAccountId = null)
    {
        // Base query con filtro por usuario si está disponible
        $baseQuery = Transaccion::query();
        if ($userGoogleAccountId) {
            $baseQuery->where('google_account_id', $userGoogleAccountId);
        }
        
        $currentYear = Carbon::now()->year;
        $monthlyData = [];
        $monthNames = [
            'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
            'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
        ];
        
        // Obtener datos mensuales del año actual
        for ($month = 1; $month <= 12; $month++) {
            $startOfMonth = Carbon::create($currentYear, $month, 1)->startOfMonth();
            $endOfMonth = Carbon::create($currentYear, $month, 1)->endOfMonth();
            
            $monthlyTransactions = (clone $baseQuery)->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
            $monthlyData[] = [
                'month' => $monthNames[$month - 1],
                'amount' => $monthlyTransactions->sum('monto'),
                'count' => $monthlyTransactions->count()
            ];
        }
        
        // Calcular estadísticas generales
        $totalTransactions = (clone $baseQuery)->count();
        $totalAmount = (clone $baseQuery)->sum('monto');
        $averageTransaction = $totalTransactions > 0 ? $totalAmount / $totalTransactions : 0;
        
        // Obtener el mes con más transacciones
        $maxMonth = collect($monthlyData)->max('amount');
        $maxMonthData = collect($monthlyData)->firstWhere('amount', $maxMonth);
        
        // Calcular porcentaje de crecimiento mensual
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth > 1 ? $currentMonth - 1 : 12;
        $currentMonthAmount = $monthlyData[$currentMonth - 1]['amount'];
        $previousMonthAmount = $monthlyData[$previousMonth - 1]['amount'];
        
        $growthPercentage = 0;
        if ($previousMonthAmount > 0) {
            $growthPercentage = (($currentMonthAmount - $previousMonthAmount) / $previousMonthAmount) * 100;
        } elseif ($currentMonthAmount > 0) {
            $growthPercentage = 100;
        }
        
        return [
            'monthly' => $monthlyData,
            'totals' => [
                'transactions' => $totalTransactions,
                'amount' => $totalAmount,
                'average' => $averageTransaction
            ],
            'max_month' => $maxMonthData,
            'growth_percentage' => round($growthPercentage, 1)
        ];
    }

    private function getChartThreeDataByPeriod($period = 'mes', $userGoogleAccountId = null)
    {
        // Base query con filtro por usuario si está disponible
        $baseQuery = Transaccion::query();
        if ($userGoogleAccountId) {
            $baseQuery->where('google_account_id', $userGoogleAccountId);
        }
        
        $data = [];
        
        switch ($period) {
            case 'semana':
                // Datos por día de la semana actual
                $startOfWeek = Carbon::now()->startOfWeek();
                $endOfWeek = Carbon::now()->endOfWeek();
                $dayNames = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
                
                for ($i = 0; $i < 7; $i++) {
                    $day = $startOfWeek->copy()->addDays($i);
                    $dayTransactions = (clone $baseQuery)->whereDate('created_at', $day);
                    
                    $data[] = [
                        'period' => $dayNames[$i],
                        'transactions' => $dayTransactions->count(),
                        'amount' => $dayTransactions->sum('monto')
                    ];
                }
                break;
                
            case 'año':
                // Datos por año (últimos 5 años)
                $currentYear = Carbon::now()->year;
                for ($i = 4; $i >= 0; $i--) {
                    $year = $currentYear - $i;
                    $yearTransactions = (clone $baseQuery)->whereYear('created_at', $year);
                    
                    $data[] = [
                        'period' => (string)$year,
                        'transactions' => $yearTransactions->count(),
                        'amount' => $yearTransactions->sum('monto')
                    ];
                }
                break;
                
            case 'mes':
            default:
                // Datos por mes del año actual
                $currentYear = Carbon::now()->year;
                $monthNames = [
                    'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                ];

                for ($month = 1; $month <= 12; $month++) {
                    $startOfMonth = Carbon::create($currentYear, $month, 1)->startOfMonth();
                    $endOfMonth = Carbon::create($currentYear, $month, 1)->endOfMonth();

                    $monthlyTransactions = (clone $baseQuery)->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                    
                    $data[] = [
                        'period' => $monthNames[$month - 1],
                        'transactions' => $monthlyTransactions->count(),
                        'amount' => $monthlyTransactions->sum('monto')
                    ];
                }
                break;
        }

        return [
            'data' => $data,
            'period' => $period
        ];
    }

    public function getChartThreeData(Request $request)
    {
        $period = $request->input('period', 'mes');
        
        // Obtener el ID de la cuenta de Google del usuario autenticado
        $userGoogleAccountId = $this->getUserGoogleAccountId();
        
        try {
            $data = $this->getChartThreeDataByPeriod($period, $userGoogleAccountId);
            
            return response()->json([
                'success' => true,
                'data' => $data['data'],
                'period' => $data['period']
            ]);
        } catch (\Exception $e) {
            Log::error('Error en getChartThreeData:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener datos del gráfico',
                'data' => []
            ], 500);
        }
    }
}
