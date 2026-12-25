import React from 'react'
import { BrowserRouter, Route, Routes } from 'react-router-dom'
import Sidebar from './layouts/Sidebar'
import Home from './pages/Home'
import Products from './pages/Product'

function App() {
  return (
    <div>
      <BrowserRouter>
      <Routes>
        <Route path='/' element={<Sidebar/>}>
          <Route index element = {<Home/>}/>
          <Route path='/products' element ={<Products/>}/>
        </Route>
        
      </Routes>
      </BrowserRouter>
    </div>
  )
}

export default App
