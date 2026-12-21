<?php
final class User
{
    public static function find(string $id): ?array
    {
        return record('users', $id);
    }

    public static function byLogin(string $login): ?array
    {
        $email = strtolower($login);
        $phone = phoneNumber($login);
        foreach (records('users') as $person) {
            $contact = $person['contact'];
            if ($contact['email'] === $email || ($phone && ($contact['phone'] ?? null) === $phone)) {
                return $person;
            }
        }
        return null;
    }

    public static function create(string $name, string $email, string $phone, string $password,
        string $role, ?string $createdBy = null): string
    {
        if (self::byLogin($email) || self::byLogin($phone)) {
            throw new DomainException('An account already uses this email or phone number.');
        }
        $people = records('users');
        $id = 'U'.bin2hex(random_bytes(8));
        $people[] = [
            'id'=>$id, 'display_name'=>$name, 'roles'=>[$role], 'status'=>'active',
            'password_hash'=>password_hash($password, PASSWORD_DEFAULT),
            'contact'=>['email'=>$email, 'phone'=>$phone, 'email_verified'=>false, 'phone_verified'=>false],
            'location'=>['area'=>'', 'state'=>'Delta', 'country'=>'Nigeria'],
            'preferences'=>['email_new_message'=>false], 'joined_on'=>date('Y-m-d'),
            'agent_profile'=>null, 'photo'=>null, 'created_by'=>$createdBy,
        ];
        saveRecords(['users'=>$people]);
        return $id;
    }
}
