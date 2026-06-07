import { IAssocString } from '#CommonJs/Types/Associative types'


export function validationMessages (data : any[])
{
    const messages : IAssocString = {
        password: `Password should be atleast ${data[1]} characters.`,
        passwordConfirm: 'Please confirm your password.',
        passwordMatch: 'Passwords do not match.',
        country: 'Specify your country of residence.',
        terms: 'You must agree to the terms and conditions.',
        tokenExpire: 'Your session has expired.',
        verificationCode: 'Wrong verification code.'
    }

    return messages[data[0]]
}
