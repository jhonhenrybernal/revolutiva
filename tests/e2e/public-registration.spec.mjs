import { test, expect } from '@playwright/test';

test('el visitante puede abrir el registro de empresa y pasar al inicio de sesión', async ({ page }) => {
    const response = await page.goto('/');
    expect(response.ok()).toBeTruthy();
    await page.getByRole('link', { name: 'Registrar empresa', exact: true }).click();
    await expect(page).toHaveURL(/\/registro\/empresa$/);
    await expect(page.getByLabel('Nombre de la empresa', { exact: true })).toBeVisible();
    await expect(page.getByLabel('Nombre de quien administrará la cuenta')).toBeVisible();
    await expect(page.getByLabel('Correo de trabajo')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Enviar solicitud' })).toBeEnabled();
    await page.getByRole('link', { name: 'Inicia sesión', exact: true }).click();
    await expect(page).toHaveURL(/\/login$/);
    await expect(page.getByLabel('Correo electrónico', { exact: true })).toBeVisible();
    await expect(page.getByLabel('Contraseña', { exact: true })).toBeVisible();
});
