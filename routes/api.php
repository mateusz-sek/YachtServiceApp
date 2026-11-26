use Illuminate\Support\Facades\Route;
use App\Models\Repair;

Route::get('/repairs/unpaid', function () {
    $unpaidRepairs = Repair::with('ship.ownerShip')
        ->where('payemnt_done', 0)
        ->orderBy('date_of_payment')
        ->get();

    return response()->json([
        'status' => 'success',
        'unpaid_count' => $unpaidRepairs->count(),
        'total_debt_pln' => $unpaidRepairs->sum('price'),
        'data' => $unpaidRepairs
    ], 200);
})->name('api.repairs.unpaid');
