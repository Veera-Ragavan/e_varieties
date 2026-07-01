import React from 'react'
import Menubar from '../Menubar'
import Footer from '../Footer'

function Login() {
  return (
    <div>
        <div>
            <Menubar/>
        </div>
        <div className='login'>
            <form action="">
                <h3>Login</h3>
                <input type="mail" name='email' id='email' placeholder='Email' required/><br />
        <input type="password" name="password" id="password" placeholder='Password' required/><br />
         <a href="#" className='forget'>Forget password</a>
        <button type='submit' className='btn btn-dark'><a className='button' href={'/'}>Login</a></button>
            </form>
            <a href={'/register'} className='create'>Create account</a>
        </div>
        <div>
            <Footer/>
        </div>
    </div>
  )
}

export default Login