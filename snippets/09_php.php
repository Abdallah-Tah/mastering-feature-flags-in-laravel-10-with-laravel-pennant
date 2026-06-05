public function showProfile()
    {
        if (feature('new-profile-page')) {
            return view('profile.new');
        }

        return view('profile.old');
    }
