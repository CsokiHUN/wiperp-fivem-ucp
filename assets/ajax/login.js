function loginUser()
{
	// var email = document.getElementById('email').value;
	// var password = document.getElementById('password').value;
	// var dataString='email='+email + '&password='+password;
	
	// return false;

	// console.log('login :)');
	// const res = fetch('/?page=ajax&function=userlogin', {
	// 	method: 'GET',
	// 	mode: 'no-cors',
	// 	cache: 'no-cache',
	// })
	const res = fetch('inc/steamauth/steamauth.php?login', {
		method: 'GET',
		mode: 'no-cors',
		cache: 'no-cache',
	})
	.then(res => res.json())
	.then(data => {
		if (data.location) {
			window.location = data.location
		}
			
		// console.log(data);
	})

	// window.location = "inc/steamauth/steamauth.php?login";
}