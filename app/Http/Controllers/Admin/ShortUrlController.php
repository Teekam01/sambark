<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Constant;
use App\Http\Controllers\ResponseController;
use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ShortUrlController extends ResponseController
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = $this->getData($request);

            $draw   = intval($request->get('draw'));
            $start  = intval($request->get('start'));
            $length = intval($request->get('length'));

            $recordsTotal = $query->count();

            // Apply pagination
            $data = $query->skip($start)
                ->take($length)
                ->get();

            $result = [
                'draw'            => $draw,
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsTotal,
                'data'            => []
            ];

            foreach ($data as $key => $row) {
                $result['data'][] = [
                    'id'           => $key + 1,
                    'original_url' => Str::limit($row->original_url, 30, '...'),
                    'short_code'   => url('/s/' . $row->short_code),
                    'click_count'  => $row->click_count,
                    'created_at'   => $row->created_at->format('d M Y, h:i A'),
                ];
            }

            return response()->json($result);
        }

        return view('admin.sort_url.index', ['title' => 'Short URL List']);
    }

    public function getData(Request $request)
    {
        $sortable = ['id', 'original_url', 'short_code', 'click_count', 'created_at'];
        $orderCol = $request->input('order.0.column', 4);
        $orderDir = $request->input('order.0.dir', 'desc');

        $loginUserRole =  Auth::user()->roles[0]->name;
        if ($loginUserRole == Constant::ROLE_ADMIN) {
            $query = ShortUrl::orderBy($sortable[$orderCol], $orderDir);
        } elseif ($loginUserRole == Constant::ROLE_MEMBER) {
            $query = ShortUrl::where('user_id', '!=', Auth::user()->id)->orderBy($sortable[$orderCol], $orderDir);
        } elseif ($loginUserRole == Constant::ROLE_SUPER_ADMIN) {
            $query = ShortUrl::where('company_id', 0)->orderBy($sortable[$orderCol], $orderDir);
        } else {
            $query = ShortUrl::orderBy($sortable[$orderCol], $orderDir);
        }

        return $query;
    }


    public function form($id = null)
    {
        $result = ['title' => 'Add New Link'];
        return view('admin.sort_url.form', $result);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'url' => 'required|url|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first());
        }




        $roles = Auth::user()->roles->pluck('name')->toArray();
        if (array_intersect($roles, [Constant::ROLE_SUPER_ADMIN, Constant::ROLE_ADMIN, Constant::ROLE_MEMBER])) {
            return $this->errorResponse(
                'Access denied. Super Admin, Admin and Member are not allowed to create short links.',
                403
            );
        }


        DB::beginTransaction();
        try {
            $shortCode = Str::random(6);
            $data = [
                'user_id'       => Auth::id(),
                'company_id'    => 1,
                'original_url'  => $request->url,
                'short_code'    => $shortCode,
                'click_count'   => 0,
            ];

            ShortUrl::create($data);

            DB::commit();

            return $this->successResponse([], 'Link details have been saved.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage());
        }
    }
}
