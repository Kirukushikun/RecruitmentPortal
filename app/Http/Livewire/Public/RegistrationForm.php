<?php

namespace App\Http\Livewire\Public;

use Livewire\Component;

use App\Models\Applicants as AL;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class RegistrationForm extends Component
{
    public $last_name,
        $first_name,
        $middle_name,
        $suffix,
        $email,
        $phone_number,
        $date_of_birth,
        $sex,
        $marital_status,
        $citizenship,
        $educational_attainment,
        $programme,
        $school,
        $region,
        $province = 1,
        $city,
        $barangay,
        $street_address,
        $zip_code,
        $password,
        $password_confirmation,
        $accepted_terms = false;

    public $regions = [], $provinces = [], $cities = [], $barangays = [];

    public $listeners = ['createNewRecord'];

    public $employment_status = '';

    protected function rules()
    {
        return [
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'required|string|max:14',
            'date_of_birth' => 'required|date',
            'sex' => 'required|string|max:7',
            'marital_status' => 'required|string|max:20',
            'citizenship' => 'required|string|max:255',
            'educational_attainment' => 'required|string|max:255',
            'programme' => 'nullable|string|max:255',
            'school' => 'nullable|string|max:255',
            'region' => 'required|string|max:255',
            'province' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'street_address' => 'required|string|max:255',
            'zip_code' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
            'accepted_terms' => 'accepted',
        ];
    }

    public function messages()
    {
        return [
            'last_name.required' => 'The field "Last Name:" is Required',
            'first_name.required' => 'The field "First Name:" is Required',
            'phone_number.required' => 'The field "Phone Number:" is Required',
            'date_of_birth.required' => 'The field "Date of Birth:" is Required',
            'sex.required' => 'The field "Sex:" is Required',
            'marital_status.required' => 'The field "Marital Status:" is Required',
            'citizenship.required' => 'The field "Citizenship:" is Required',
            'educational_attainment.required' => 'The field "Educational Attainment:" is Required',
            'region.required' => 'The field "Region:" is Required',
            // 'province.required' => 'The field "Province:" is Required',
            'city.required' => 'The field "City:" is Required',
            'barangay.required' => 'The field "Barangay:" is Required',
            'street_address.required' => 'The field "Street Address:" is Required',
            'zip_code.required' => 'The field "Zip Code:" is Required',
            'password.required' => 'The field "Password:" is Required',
            'password.min' => 'The field "Password:" must be at least 8 characters',
            'password.confirmed' => 'The field "Confirm Password:" does not match',
            'password_confirmation.required' => 'The field "Confirm Password:" is Required',
            'password_confirmation.min' => 'The field "Confirm Password:" must be at least 8 characters',
            'last_name.max' => 'The field "Last Name:" must not exceed 255 characters',
            'first_name.max' => 'The field "First Name:" must not exceed 255 characters',
            'middle_name.max' => 'The field "Middle Name:" must not exceed 255 characters',
            'suffix.max' => 'The field "Suffix:" must not exceed 10 characters',
            'email.email' => 'The field "Email:" must be a valid email address',
            'email.max' => 'The field "Email:" must not exceed 255 characters',
            'phone_number.max' => 'The field "Phone Number:" must not exceed 14 characters',
        ];
    }

    public function mount()
    {
        $this->loadRegions();
        $this->province = 1;
        $this->last_name = old('last_name');
        $this->first_name = old('first_name');
        $this->middle_name = old('middle_name');
        $this->suffix = old('suffix');
        $this->email = old('email');
        $this->phone_number = old('phone_number');
        $this->date_of_birth = old('date_of_birth');
        $this->sex = old('sex');
        $this->marital_status = old('marital_status');
        $this->citizenship = old('citizenship');
        $this->educational_attainment = old('education');
        $this->programme = old('programme');
        $this->school = old('school');
        $this->region = old('region');
        $this->province = old('province');
        $this->city = old('city');
        $this->barangay = old('barangay');
        $this->street_address = old('street_address');
        $this->zip_code = old('zip_code');
        $this->password = old('password');
        $this->password_confirmation = old('password_confirmation');
        $this->accepted_terms = old('check_terms') ? true : false;
    }

    public function createNewRecord()
    {
        $this->validate();

        AL::create([
            'last_name' => $this->last_name,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'suffix' => $this->suffix,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'date_of_birth' => $this->date_of_birth,
            'sex' => $this->sex,
            'marital_status' => $this->marital_status,
            'citizenship' => $this->citizenship,
            'educational_attainment' => $this->educational_attainment,
            'programme' => $this->programme,
            'school' => $this->school,
            'region' => $this->region,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'street_address' => $this->street_address,
            'zip_code' => $this->zip_code,
            'employment_status' => $this->employment_status,
            'password' => Hash::make($this->password),
            'active_status' => true,
            'deleted_status' => false,
        ]);

        // session()->flash('success', 'You are Successfully Registered!');
        // return redirect('/applicant/signin');

        if (Auth::guard('applicant')->attempt([
            'email' => $this->email,
            'password' => $this->password
        ])) {
            session()->flash('success', 'You have successfully registered and logged in as an applicant.');
            return redirect()->route('applicant.dashboard');
        } else {
            session()->flash('failed', 'Registration successful, but login failed. Please try again.');
            return redirect()->route('applicant.signin');
        }
    }

    // Real-time Validation
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedRegion($value)
    {
        $this->province = null;
        $this->city = null;
        $this->barangay = null;
        $this->provinces = [];

        if ($value === '130000000') { // NCR Region Code
            // Directly load cities under NCR
            $this->loadCitiesFromRegion($value);
        } else {
            $this->loadProvinces($value);
        }
    }


    public function updatedProvince($value)
    {
        $this->city = null;
        $this->barangay = null;
        $this->loadCities($value);
    }

    public function updatedCity($value)
    {
        $this->barangay = null;
        $this->loadBarangays($value);
    }

    public function loadCitiesFromRegion($regionCode)
    {
        $response = Http::get("https://psgc.gitlab.io/api/regions/{$regionCode}/cities-municipalities/");
        $this->cities = $response->json();
    }


    public function loadRegions()
    {
        $response = Http::get('https://psgc.gitlab.io/api/regions/');
        $this->regions = $response->json();
    }

    public function loadProvinces($regionCode)
    {
        $response = Http::get("https://psgc.gitlab.io/api/regions/{$regionCode}/provinces/");
        $this->provinces = $response->json();
    }

    public function loadCities($provinceCode)
    {
        $response = Http::get("https://psgc.gitlab.io/api/provinces/{$provinceCode}/cities-municipalities/");
        $this->cities = $response->json();
    }

    public function loadBarangays($cityCode)
    {
        $response = Http::get("https://psgc.gitlab.io/api/cities-municipalities/{$cityCode}/barangays/");
        $this->barangays = $response->json();
    }

    public function render()
    {
        return view('livewire.public.registration-form');
    }
}
