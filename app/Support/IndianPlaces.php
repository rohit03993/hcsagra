<?php

namespace App\Support;

class IndianPlaces
{
    /**
     * Main cities for each state and union territory.
     * Other is included so a smaller town can still be registered.
     *
     * @return array<string, list<string>>
     */
    public static function all(): array
    {
        $places = [
            'Andaman and Nicobar Islands' => ['Port Blair'],
            'Andhra Pradesh' => ['Guntur', 'Kakinada', 'Kurnool', 'Nellore', 'Rajahmundry', 'Tirupati', 'Vijayawada', 'Visakhapatnam'],
            'Arunachal Pradesh' => ['Itanagar', 'Naharlagun', 'Pasighat', 'Tawang', 'Ziro'],
            'Assam' => ['Dibrugarh', 'Guwahati', 'Jorhat', 'Nagaon', 'Silchar', 'Tezpur'],
            'Bihar' => ['Bhagalpur', 'Darbhanga', 'Gaya', 'Muzaffarpur', 'Patna', 'Purnia'],
            'Chandigarh' => ['Chandigarh'],
            'Chhattisgarh' => ['Bhilai', 'Bilaspur', 'Durg', 'Korba', 'Raipur'],
            'Dadra and Nagar Haveli and Daman and Diu' => ['Daman', 'Diu', 'Silvassa'],
            'Delhi' => ['Delhi', 'New Delhi'],
            'Goa' => ['Mapusa', 'Margao', 'Panaji', 'Vasco da Gama'],
            'Gujarat' => ['Ahmedabad', 'Bhavnagar', 'Gandhinagar', 'Jamnagar', 'Rajkot', 'Surat', 'Vadodara'],
            'Haryana' => ['Ambala', 'Faridabad', 'Gurugram', 'Hisar', 'Karnal', 'Panipat', 'Rohtak', 'Sonipat'],
            'Himachal Pradesh' => ['Dharamshala', 'Kullu', 'Manali', 'Mandi', 'Shimla', 'Solan'],
            'Jammu and Kashmir' => ['Anantnag', 'Baramulla', 'Jammu', 'Srinagar'],
            'Jharkhand' => ['Bokaro', 'Deoghar', 'Dhanbad', 'Jamshedpur', 'Ranchi'],
            'Karnataka' => ['Belagavi', 'Bengaluru', 'Davangere', 'Hubballi', 'Mangaluru', 'Mysuru', 'Shivamogga'],
            'Kerala' => ['Kannur', 'Kochi', 'Kollam', 'Kozhikode', 'Thiruvananthapuram', 'Thrissur'],
            'Ladakh' => ['Kargil', 'Leh'],
            'Lakshadweep' => ['Kavaratti'],
            'Madhya Pradesh' => ['Bhopal', 'Gwalior', 'Indore', 'Jabalpur', 'Rewa', 'Sagar', 'Ujjain'],
            'Maharashtra' => ['Aurangabad', 'Kolhapur', 'Mumbai', 'Nagpur', 'Nashik', 'Pune', 'Solapur', 'Thane'],
            'Manipur' => ['Churachandpur', 'Imphal', 'Thoubal'],
            'Meghalaya' => ['Jowai', 'Shillong', 'Tura'],
            'Mizoram' => ['Aizawl', 'Lunglei'],
            'Nagaland' => ['Dimapur', 'Kohima', 'Mokokchung'],
            'Odisha' => ['Berhampur', 'Bhubaneswar', 'Cuttack', 'Puri', 'Rourkela', 'Sambalpur'],
            'Puducherry' => ['Karaikal', 'Puducherry'],
            'Punjab' => ['Amritsar', 'Bathinda', 'Jalandhar', 'Ludhiana', 'Mohali', 'Patiala'],
            'Rajasthan' => ['Ajmer', 'Alwar', 'Bharatpur', 'Bikaner', 'Jaipur', 'Jodhpur', 'Kota', 'Udaipur'],
            'Sikkim' => ['Gangtok', 'Namchi'],
            'Tamil Nadu' => ['Chennai', 'Coimbatore', 'Madurai', 'Salem', 'Tiruchirappalli', 'Tirunelveli', 'Vellore'],
            'Telangana' => ['Hyderabad', 'Karimnagar', 'Khammam', 'Nizamabad', 'Warangal'],
            'Tripura' => ['Agartala', 'Dharmanagar', 'Udaipur'],
            'Uttar Pradesh' => ['Agra', 'Aligarh', 'Ayodhya', 'Bareilly', 'Firozabad', 'Ghaziabad', 'Gorakhpur', 'Jhansi', 'Kanpur', 'Lucknow', 'Mathura', 'Meerut', 'Moradabad', 'Noida', 'Prayagraj', 'Saharanpur', 'Varanasi'],
            'Uttarakhand' => ['Dehradun', 'Haldwani', 'Haridwar', 'Nainital', 'Rishikesh', 'Roorkee'],
            'West Bengal' => ['Asansol', 'Durgapur', 'Howrah', 'Kharagpur', 'Kolkata', 'Siliguri'],
        ];

        foreach ($places as $state => $cities) {
            $places[$state][] = 'Other';
        }

        return $places;
    }
}
