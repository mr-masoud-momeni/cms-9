<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plan;
use App\Models\Permission;
use App\Models\Role;
use App\Services\ShopLogoService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $Users = User::all()->sortBy('id');
        $permissions = Permission::all()->sortBy('id');
        $Roles = Role::all()->sortBy('id');
        $plans = Plan::orderBy('products_limit')->get();
        return view('Backend.auth.register', compact('permissions', 'Roles', 'Users', 'plans'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->merge([
            'domain' => $this->normalizeDomain((string) $request->input('domain', '')),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nameStore' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', 'max:253', 'regex:/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/', Rule::unique('shops', 'domain')],
            'description' => ['nullable', 'string', 'max:1000'],
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        $password = $this->generatePassword();

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($password),
        ]);

        if ($request->filled('permission')) {
            $user->attachPermissions($request->permission);
        }

        if ($request->filled('Role')) {
            $user->attachRoles($request->Role);
        }

        $logo = $request->file('logo')
            ? app(ShopLogoService::class)->upload($request->file('logo'))
            : null;

        $domain = $this->normalizeDomain($request->domain);

        $shop = $user->shop()->create([
            'name' => $request->nameStore,
            'domain' => $domain,
            'slug' => $request->nameStoreEn,
            'logo' => $logo,
            'description' => $request->description,
            'plan_id' => $request->input('plan_id'),
        ]);

        return redirect()
            ->route('register.index')
            ->with('credentials', [
                'user_name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'uuid' => $user->uuid,
                'shop_name' => $shop->name,
                'login_url' => $this->buildLoginUrl($user),
                'password' => $password,
            ]);
    }

    public function regeneratePassword($uuid)
    {
        $user = User::where('uuid', $uuid)->firstOrFail();

        abort_unless($user->shop, 404);

        $password = $this->generatePassword();

        $user->update([
            'password' => Hash::make($password),
        ]);

        return redirect()
            ->route('register.index')
            ->with('credentials', [
                'user_name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'uuid' => $user->uuid,
                'shop_name' => $user->shop->name,
                'login_url' => $this->buildLoginUrl($user),
                'password' => $password,
            ])
            ->with('password_regenerated', true);
    }

    private function generatePassword(): string
    {
        return bin2hex(random_bytes(8));
    }

    private function normalizeDomain(string $domain): string
    {
        $domain = trim($domain);

        if ($domain === '') {
            return '';
        }

        // Accept a full URL or a bare hostname, but store only the hostname.
        $url = preg_match('#^https?://#i', $domain) ? $domain : '//' . ltrim($domain, '/');
        $host = parse_url($url, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return strtolower($domain);
        }

        $host = strtolower(rtrim($host, '.'));

        // Store the canonical non-www hostname used by shop resolution.
        if (strpos($host, 'www.') === 0) {
            $host = substr($host, 4);
        }

        return $host;
    }

    private function buildLoginUrl(User $user): string
    {
        $domain = $this->normalizeDomain($user->shop->domain);

        if (!preg_match('#^https?://#i', $domain)) {
            $domain = 'https://' . $domain;
        }

        return rtrim($domain, '/') . '/shop/' . $user->path . '/login';
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($uuid)
    {
        $User = User::where('uuid', $uuid)->firstOrFail();
        $permissions = Permission::all()->sortBy('id');
        $Roles = Role::all()->sortBy('id');
        $plans = Plan::orderBy('products_limit')->get();
        return view('Backend.auth.EditUser', compact('User', 'permissions', 'Roles', 'plans'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->merge([
            'domain' => $this->normalizeDomain((string) $request->input('domain', '')),
        ]);

        $domainUniqueRule = Rule::unique('shops', 'domain');
        if ($user->shop) {
            $domainUniqueRule->ignore($user->shop->id);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20', 'unique:users,phone,' . $id],
            'nameStore' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', 'max:253', 'regex:/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/', $domainUniqueRule],
            'description' => ['nullable', 'string', 'max:1000'],
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);
        $user->name = $request->name;
        $user->phone = $request->phone;
        if($request->email && $request->email !== $user->email){
            $request->validate([
                'email' => ['string', 'email', 'max:255', 'unique:users,email,' . $id],
            ]);
            $user->email= $request->email;
            $user->email_verified_at = NULL;
        }
        if($request->password){
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->password= Hash::make($request->password);
        }
        if(! $request->permission){
            $permissions = Permission::all();
            $user->detachPermissions($permissions);
        }
        if(! $request->Role){
            $Roles = Role::all();
            $user->detachRoles($Roles);
        }
        if($request->Role){
            $user->syncRoles($request->Role);
        }
        if($request->permission){
            $user->syncPermissions($request->permission);
        }
        if(isset($request['nameStore']) && isset($user->shop()->first()->id) ){
            $shop = $user->shop()->first();
            $oldLogo = $shop->logo;
            $newLogo = $request->file('logo') ? app(ShopLogoService::class)->upload($request->file('logo')) : $oldLogo;
            $shop->update([
                'name' => $request->nameStore,
                'domain' => $this->normalizeDomain($request->domain),
                'slug' => $request->nameStoreEn,
                'logo' => $newLogo,
                'description' => $request->description,
                'plan_id' => $request->input('plan_id'),
            ]);
            if ($request->file('logo') && $oldLogo) {
                app(ShopLogoService::class)->delete($oldLogo);
            }
        }
        else{
            $logo = $request->file('logo') ? app(ShopLogoService::class)->upload($request->file('logo')) : null;
            $user->shop()->create([
                'name' => $request->nameStore,
                'domain' => $this->normalizeDomain($request->domain),
                'slug' => $request->nameStoreEn,
                'logo' => $logo,
                'description' => $request->description,
                'plan_id' => $request->input('plan_id'),
            ]);
        }
        $user->save();
        return redirect(route('register.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
