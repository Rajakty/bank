/*#include <iostream>
using namespace std;

class BankAccount
{
private:
    int accountNumber;
    string name;
    float balance;

public:

    // Function to create account
    void createAccount()
    {
        cout << "\nEnter Account Number: ";
        cin >> accountNumber;

        cout << "Enter Account Holder Name: ";
        cin >> name;

        cout << "Enter Initial Balance: ";
        cin >> balance;

        cout << "\nAccount Created Successfully!";
    }

    // Function to display account details
    void displayAccount()
    {
        cout << "\nAccount Number: " << accountNumber;
        cout << "\nAccount Holder Name: " << name;
        cout << "\nBalance: " << balance;
    }
};

int main()
{
    BankAccount acc;
    int choice;

    do
    {
        cout << "\n\n===== BANK MANAGEMENT SYSTEM =====";
        cout << "\n1. Create Account";
        cout << "\n2. Display Account";
        cout << "\n3. Exit";
        cout << "\nEnter your choice: ";
        cin >> choice;

        switch(choice)
        {
            case 1:
                acc.createAccount();
                break;

            case 2:
                acc.displayAccount();
                break;

            case 3:
                cout << "\nThank You!";
                break;

            default:
                cout << "\nInvalid Choice!";
        }

    } while(choice != 3);

    return 0;
}*/
/*#include <iostream>
using namespace std;

class BankAccount
{
private:
    int accountNumber;
    string name;
    float balance;

public:

    // Create Account
    void createAccount()
    {
        cout << "\nEnter Account Number: ";
        cin >> accountNumber;

        cout << "Enter Account Holder Name: ";
        cin >> name;

        cout << "Enter Initial Balance: ";
        cin >> balance;

        cout << "\nAccount Created Successfully!";
    }

    // Display Account
    void displayAccount()
    {
        cout << "\nAccount Number: " << accountNumber;
        cout << "\nAccount Holder Name: " << name;
        cout << "\nBalance: " << balance;
    }

    // Deposit Money
    void deposit()
    {
        float amount;

        cout << "\nEnter Amount to Deposit: ";
        cin >> amount;

        balance = balance + amount;

        cout << "\nAmount Deposited Successfully!";
    }

    // Withdraw Money
    void withdraw()
    {
        float amount;

        cout << "\nEnter Amount to Withdraw: ";
        cin >> amount;

        if(amount > balance)
        {
            cout << "\nInsufficient Balance!";
        }
        else
        {
            balance = balance - amount;
            cout << "\nAmount Withdrawn Successfully!";
        }
    }

    // Check Balance
    void checkBalance()
    {
        cout << "\nCurrent Balance: " << balance;
    }
};

int main()
{
    BankAccount acc;
    int choice;

    do
    {
        cout << "\n\n===== BANK MANAGEMENT SYSTEM =====";
        cout << "\n1. Create Account";
        cout << "\n2. Display Account";
        cout << "\n3. Deposit Money";
        cout << "\n4. Withdraw Money";
        cout << "\n5. Check Balance";
        cout << "\n6. Exit";
        cout << "\nEnter your choice: ";
        cin >> choice;

        switch(choice)
        {
            case 1:
                acc.createAccount();
                break;

            case 2:
                acc.displayAccount();
                break;

            case 3:
                acc.deposit();
                break;

            case 4:
                acc.withdraw();
                break;

            case 5:
                acc.checkBalance();
                break;

            case 6:
                cout << "\nThank You!";
                break;

            default:
                cout << "\nInvalid Choice!";
        }

    } while(choice != 6);

    return 0;
}*/
/*#include <iostream>
#include <fstream>
using namespace std;

class BankAccount
{
private:
    int accountNumber;
    string name;
    float balance;

public:

    // Create Account and Save to File
    void createAccount()
    {
        ofstream file("bank.txt", ios::app);

        cout << "\nEnter Account Number: ";
        cin >> accountNumber;

        cout << "Enter Account Holder Name: ";
        cin >> name;

        cout << "Enter Initial Balance: ";
        cin >> balance;

        // Save data into file
        file << accountNumber << " "
             << name << " "
             << balance << endl;

        file.close();

        cout << "\nAccount Created and Saved!";
    }

    // Display All Accounts from File
    void displayAccount()
    {
        ifstream file("bank.txt");

        cout << "\n--- Account Records ---\n";

        while(file >> accountNumber >> name >> balance)
        {
            cout << "\nAccount Number: " << accountNumber;
            cout << "\nName: " << name;
            cout << "\nBalance: " << balance;
            cout << "\n----------------------";
        }

        file.close();
    }

    // Deposit Money
    void deposit()
    {
        int accNo;
        float amount;

        cout << "\nEnter Account Number: ";
        cin >> accNo;

        cout << "Enter Amount to Deposit: ";
        cin >> amount;

        ifstream file("bank.txt");
        ofstream temp("temp.txt");

        while(file >> accountNumber >> name >> balance)
        {
            if(accountNumber == accNo)
            {
                balance += amount;
                cout << "\nAmount Deposited!";
            }

            temp << accountNumber << " "
                 << name << " "
                 << balance << endl;
        }

        file.close();
        temp.close();

        remove("bank.txt");
        rename("temp.txt", "bank.txt");
    }

    // Withdraw Money
    void withdraw()
    {
        int accNo;
        float amount;

        cout << "\nEnter Account Number: ";
        cin >> accNo;

        cout << "Enter Amount to Withdraw: ";
        cin >> amount;

        ifstream file("bank.txt");
        ofstream temp("temp.txt");

        while(file >> accountNumber >> name >> balance)
        {
            if(accountNumber == accNo)
            {
                if(amount > balance)
                {
                    cout << "\nInsufficient Balance!";
                }
                else
                {
                    balance -= amount;
                    cout << "\nAmount Withdrawn!";
                }
            }

            temp << accountNumber << " "
                 << name << " "
                 << balance << endl;
        }

        file.close();
        temp.close();

        remove("bank.txt");
        rename("temp.txt", "bank.txt");
    }
};

int main()
{
    BankAccount acc;
    int choice;

    do
    {
        cout << "\n\n===== BANK MANAGEMENT SYSTEM =====";
        cout << "\n1. Create Account";
        cout << "\n2. Display Accounts";
        cout << "\n3. Deposit Money";
        cout << "\n4. Withdraw Money";
        cout << "\n5. Exit";
        cout << "\nEnter your choice: ";
        cin >> choice;

        switch(choice)
        {
            case 1:
                acc.createAccount();
                break;

            case 2:
                acc.displayAccount();
                break;

            case 3:
                acc.deposit();
                break;

            case 4:
                acc.withdraw();
                break;

            case 5:
                cout << "\nThank You!";
                break;

            default:
                cout << "\nInvalid Choice!";
        }

    } while(choice != 5);

    return 0;
}*/
#include <iostream>
#include <fstream>
#include <cstdio>
using namespace std;

class BankAccount
{
private:
    int accountNumber;
    string name;
    float balance;

public:

    // Create Account
    void createAccount()
    {
        ofstream file("bank.txt", ios::app);

        cout << "\nEnter Account Number: ";
        cin >> accountNumber;

        cout << "Enter Account Holder Name: ";
        cin >> name;

        cout << "Enter Initial Balance: ";
        cin >> balance;

        file << accountNumber << " "
             << name << " "
             << balance << endl;

        file.close();

        cout << "\nAccount Created Successfully!";
    }

    // Display All Accounts
    void displayAccount()
    {
        ifstream file("bank.txt");

        cout << "\n--- Account Records ---\n";

        while(file >> accountNumber >> name >> balance)
        {
            cout << "\nAccount Number: " << accountNumber;
            cout << "\nName: " << name;
            cout << "\nBalance: " << balance;
            cout << "\n----------------------";
        }

        file.close();
    }

    // Search Account
    void searchAccount()
    {
        int accNo;
        bool found = false;

        cout << "\nEnter Account Number to Search: ";
        cin >> accNo;

        ifstream file("bank.txt");

        while(file >> accountNumber >> name >> balance)
        {
            if(accountNumber == accNo)
            {
                cout << "\nAccount Found!";
                cout << "\nAccount Number: " << accountNumber;
                cout << "\nName: " << name;
                cout << "\nBalance: " << balance;

                found = true;
            }
        }

        if(!found)
        {
            cout << "\nAccount Not Found!";
        }

        file.close();
    }

    // Modify Account
    void modifyAccount()
    {
        int accNo;
        bool found = false;

        cout << "\nEnter Account Number to Modify: ";
        cin >> accNo;

        ifstream file("bank.txt");
        ofstream temp("temp.txt");

        while(file >> accountNumber >> name >> balance)
        {
            if(accountNumber == accNo)
            {
                cout << "\nEnter New Name: ";
                cin >> name;

                cout << "Enter New Balance: ";
                cin >> balance;

                cout << "\nAccount Modified!";
                found = true;
            }

            temp << accountNumber << " "
                 << name << " "
                 << balance << endl;
        }

        if(!found)
        {
            cout << "\nAccount Not Found!";
        }

        file.close();
        temp.close();

        remove("bank.txt");
        rename("temp.txt", "bank.txt");
    }

    // Delete Account
    void deleteAccount()
    {
        int accNo;
        bool found = false;

        cout << "\nEnter Account Number to Delete: ";
        cin >> accNo;

        ifstream file("bank.txt");
        ofstream temp("temp.txt");

        while(file >> accountNumber >> name >> balance)
        {
            if(accountNumber == accNo)
            {
                cout << "\nAccount Deleted!";
                found = true;
                continue;
            }

            temp << accountNumber << " "
                 << name << " "
                 << balance << endl;
        }

        if(!found)
        {
            cout << "\nAccount Not Found!";
        }

        file.close();
        temp.close();

        remove("bank.txt");
        rename("temp.txt", "bank.txt");
    }
};

int main()
{
    BankAccount acc;
    int choice;

    do
    {
        cout << "\n\n===== BANK MANAGEMENT SYSTEM =====";
        cout << "\n1. Create Account";
        cout << "\n2. Display Accounts";
        cout << "\n3. Search Account";
        cout << "\n4. Modify Account";
        cout << "\n5. Delete Account";
        cout << "\n6. Exit";
        cout << "\nEnter your choice: ";
        cin >> choice;

        switch(choice)
        {
            case 1:
                acc.createAccount();
                break;

            case 2:
                acc.displayAccount();
                break;

            case 3:
                acc.searchAccount();
                break;

            case 4:
                acc.modifyAccount();
                break;

            case 5:
                acc.deleteAccount();
                break;

            case 6:
                cout << "\nThank You!";
                break;

            default:
                cout << "\nInvalid Choice!";
        }

    } while(choice != 6);

    return 0;
}
