import React from 'react';
import { RouterProvider } from 'react-router-dom';
import { AuthProvider } from '@/context/AuthContext';
import { AvisoProvider } from '@/context/AvisoProvider';
import { ConfirmProvider } from '@/context/ConfirmProvider';
import { router } from '@/router';

export const App: React.FC = () => {
  return (
    <AvisoProvider>
      <ConfirmProvider>
        <AuthProvider>
          <RouterProvider router={router} />
        </AuthProvider>
      </ConfirmProvider>
    </AvisoProvider>
  );
};

export default App;
