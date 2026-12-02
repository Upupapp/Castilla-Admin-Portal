// Sign-in and the session (GET /auth/me). Any password works. The identifier
// picks the account: a personnel id, email or name from config/castilla_rbac.php
// (SA-001, MA-001, DH-001, DS-001, BS-...) signs in as that person, with that
// role's permissions. An identifier that matches no one is refused, so the
// sign-in screen's error state can be seen; archived or rejected accounts too.
import { on, fixtures, fail } from '../core';

const ACCOUNTS = fixtures.castilla_rbac.accounts;
const KEY = 'castilla_demo_v1:signed_in';

function findAccount(identifier) {
    const id = String(identifier || '').trim().toLowerCase();
    return ACCOUNTS.find((a) => [a.id, a.email, a.name].filter(Boolean).map((v) => String(v).toLowerCase()).includes(id)) || null;
}

function accountFor(identifier) {
    return findAccount(identifier) || ACCOUNTS[0];
}

function shape(a) {
    return {
        employee_id: a.id,
        name: a.name,
        email: a.email || `${a.id.toLowerCase()}@castilla.gov.ph`,
        role: a.roleKey,
        dept: a.dept,
        scope: a.scope,
        status: a.status === 'Approved' ? 'Active' : a.status,
        moduleKeys: a.moduleKeys || [],
        permissions: a.permissions || {},
        steps: null,
        must_change_password: false,
    };
}

function current() {
    let id = null;
    try {
        id = localStorage.getItem(KEY) || sessionStorage.getItem(KEY);
    } catch {
        id = null;
    }
    return accountFor(id);
}

on('post', '/auth/personnel/login', ({ body }) => {
    if (!body.identifier || !body.password) fail(422, 'Enter your employee ID or email and your password.', { identifier: ['Required.'] });
    const a = findAccount(body.identifier);
    if (!a) fail(422, 'No personnel account matches that Employee ID or email. Check it, or contact the ICT Office.');
    if (['Archived', 'Rejected'].includes(a.status)) fail(403, 'This account has been archived and cannot sign in. Contact the ICT Office.');
    if (a.status === 'Pending Review') fail(403, 'This account is still waiting for approval. You can sign in once an administrator approves it.');
    try {
        localStorage.setItem(KEY, a.id);
    } catch {
        // ignore
    }
    return { data: { token: `demo-token-${a.id}`, account: shape(a), mfa: { required: false, satisfied: true } } };
});

on('get', '/auth/me', () => ({ data: shape(current()) }));
on('post', '/auth/logout', () => ({ data: { ok: true } }));
on('post', '/auth/mfa/verify', () => ({ data: { token: `demo-token-${current().id}`, account: shape(current()) } }));
on('post', '/auth/mfa/resend', () => ({ data: { sent: true } }));
on('patch', '/auth/me', ({ body }) => ({ data: { ...shape(current()), ...body } }));
on('post', '/auth/password', () => ({ data: { ok: true }, message: 'Password changed.' }));
