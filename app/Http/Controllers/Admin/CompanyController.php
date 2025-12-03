<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Constant;
use App\Http\Controllers\ResponseController;
use App\Mail\InvitationMail;
use App\Models\Company;
use App\Models\InviteUser;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CompanyController extends ResponseController
{



    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->getData($request);

            $recordsTotal = Company::count();
            $recordsFiltered = $query->count();

            $draw = intval($request->get('draw'));
            $start = intval($request->get('start'));
            $length = intval($request->get('length'));


            $companyIds = $query->pluck('id');


            $statistics = $this->getCompanyStatistics($companyIds);

            $data = $query->skip($start)
                ->take($length)
                ->get();

            $result = [
                'draw' => $draw,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => []
            ];

            foreach ($data as $row) {
                $companyStats = $statistics[$row->id] ?? ['total_urls' => 0, 'total_clicks' => 0];

                $result['data'][] = [
                    'id' => $row->id,
                    'name' => $row->name,
                    'email' => $row->email,
                    'users_count' => $row->joined_users_count,
                    'total_generate_link' => $companyStats['total_urls'],
                    'total_url_hit' => $companyStats['total_clicks'], // Fixed: was always 0
                    'created_at' => $row->created_at->format('d M Y, h:i A'),
                ];
            }

            return response()->json($result);
        }

        return view('admin.company.index', ['title' => 'Company List']);
    }


    protected function getCompanyStatistics($companyIds)
    {
        if ($companyIds->isEmpty()) {
            return [];
        }

        $results = ShortUrl::selectRaw('
            invite_users.company_id,
            COUNT(DISTINCT short_urls.id) as total_urls,
            SUM(short_urls.click_count) as total_clicks
        ')
            ->join('users', 'short_urls.user_id', '=', 'users.id')
            ->join('invite_users', 'users.email', '=', 'invite_users.email')
            ->whereIn('invite_users.company_id', $companyIds)
            ->where('invite_users.status', 'accepted') // Use the correct status
            ->groupBy('invite_users.company_id')
            ->get()
            ->keyBy('company_id')
            ->map(function ($item) {
                return [
                    'total_urls' => $item->total_urls,
                    'total_clicks' => $item->total_clicks
                ];
            })
            ->toArray();

        return $results;
    }


    public function getData(Request $request)
    {
        $sortable = ['id', 'name', 'email', 'created_at'];

        $orderCol = $request->input('order.0.column', 3);
        $orderDir = $request->input('order.0.dir', 'desc');

        if (!isset($sortable[$orderCol])) {
            $orderCol = 3; // created_at
        }

        $searchValue = $request->input('search.value');



        $query = Company::withCount([
            'invites as joined_users_count' => function ($q) {
                $q->where('status', 'accepted');
            }
        ]);





        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('email', 'like', "%{$searchValue}%");
            });
        }

        $query->orderBy($sortable[$orderCol], $orderDir);

        return $query;
    }

    public function form($id = null)
    {

        $companies =  Company::select('id', 'name', 'email')->get();
        $result = ['title' => 'Add New Link', 'companies' => $companies];
        return view('admin.company.form', $result);
    }


    public function inviteUser(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'email' => 'required|email'
        ]);
        $email = $request->email;

        $systemUserCheck  =  User::where('email', $email)->first();
        if (!$systemUserCheck) {
            $emails =   User::where('id', '!=', Auth::user()->id)->pluck('email');
            return $this->errorResponse('According to the requirements, you cannot invite external users; only system-registered users are allowed. Allow Email' . $emails);
        }

        $action_roles = auth()->user()->roles->pluck('name')->toArray();
        $invite_user  = User::with('roles')->where('email', $email)->first();

        $invite_user_roles = $invite_user->roles->pluck('name')->toArray();


        if ($action_roles[0] == Constant::ROLE_SUPER_ADMIN) {
            if ($invite_user_roles[0] == Constant::ROLE_ADMIN) {
                return $this->errorResponse('SuperAdmin cannot invite an Admin to a new company.', 403);
            }
        } elseif ($action_roles[0] == Constant::ROLE_ADMIN) {
            if (in_array($invite_user_roles[0], [Constant::ROLE_ADMIN, Constant::ROLE_MEMBER])) {
                return $this->errorResponse('Admin cannot invite another Admin or Member in their own company.', 403);
            }
        }


        $exists = InviteUser::where('company_id', $request->company_id)
            ->where('email', $request->email)
            ->where('status', 'pending')
            ->first();

        if ($exists) {
            return $this->errorResponse('An invite is already pending for this user.');
        }

        $token = Str::random(40);
        $inviteLink = route('invite.accept', $token);




        $email =  $request->email;

        $invite = InviteUser::create([
            'company_id' => $request->company_id,
            'email' => $email,
            'token' => $token,
            'invited_by' => auth()->id(),
        ]);

        $inviteLink = route('invite.accept', $token);
        $companyName = "Sambark Tech PVT LTD";
        $password = ucfirst($email);


        Mail::to($request->email)->send(new InvitationMail($inviteLink, $companyName, $email, $password));
        return $this->successResponse([], 'The invitation has been sent. Please check your email.');
    }



    public function inviteUseraccept($token)
    {
        $invite = InviteUser::where('token', $token)->where('status', 'pending')->first();

        if (!$invite) {
            return view('admin.company.error');
        }

        $invite->update([
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);
        return view('admin.company.success', ['email' => $invite->email]);
    }




    public function inviteUserReject($token)
    {
        $invite = InviteUser::where('token', $token)->where('status', 'pending')->first();
        if (!$invite) {
            return view('admin.company.error');
        }
        $invite->update([
            'status' => 'revoked',
            'accepted_at' => now(),
        ]);
        return redirect()->route('admin.dashboard');
    }


    public function visit($code)
    {
        $short = ShortUrl::where('short_code', $code)->firstOrFail();
        $short->increment('click_count');
        return redirect()->away($short->original_url);
    }
}
