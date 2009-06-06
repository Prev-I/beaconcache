#include "main.h"
#include "menu.h"

Menu::Menu(MenuLevel StartCat)
{ 
    SetupCompleted = false;
    level = StartCat;
    Welcome();
}
Menu::~Menu()
{ 
    //Cleanup stuff will go here...
    text("\r\nQuitting Beacon Cache...", 0, 0);
    HangTime(3);
}
void Menu::HangTime(int WaitTime)
{
     int CurrTime = time(NULL);
     while((time(NULL) - CurrTime) < WaitTime)
     {
                      //Hangtime to display a message.
     } 
}
void Menu::Welcome()
{
     text("Welcome to Beacon Cache "VERSION"!", 0, 2);
     HangTime(1);
     if (level != home)
     {
          ErrorQuit();
     }
     else
     {
         MainSwitchPanel();
     }
}
void Menu::text(std::string line, int tabs, int newline)
{
     std::string tab_it, new_it;
     for (int start = 0; start < tabs; start++)
     {
         tab_it += "\t";
     }
     for (int start2 = 0; start2 < newline; start2++)
     {
         new_it += "\r\n";
     }
     std::cout << tab_it + line + new_it;
}
void Menu::MainSwitchPanel()
{
     if (level == home)
     {
          text("Main Menu:", 1, 1);
          MainMenuPanel();
     }
     else if (level == setup)
     {
          text("Setup Menu:", 1, 1);
          MainSetupPanel();
     }
     else if (level == exec)
     {
          text("Run Menu:", 1, 1);
          MainExecPanel();
     }
     else
     {
          ErrorQuit();
     }
}
void Menu::MainMenuPanel()
{
     //Prompt possible entries:
     if (SetupCompleted)
     {
         text("Run", 2, 1);
     }
     text("Setup", 2, 1);
     text("Quit", 2, 1);
     text("Command: ", 0, 0);
     while(true) {
         InputLine();   //Grab input:
         if (stricmp(LastCommand.c_str(), "quit") == 0)
         {
              break;
         }
         else if (stricmp(LastCommand.c_str(), "setup") == 0)
         {
              level = setup;
              MainSwitchPanel();
              break;
         }
         else if (stricmp(LastCommand.c_str(), "run") == 0 && SetupCompleted)
         {
              level = exec;
              MainSwitchPanel();
              break;
         }
         else
         {
               text(RETRY_INPUT, 1, 0); 
         }
     }
}
void Menu::MainExecPanel()
{
     text(INC_SECTION, 2, 1);
	 text(REVERT_MENU, 2, 2);
	 level = home;
     MainSwitchPanel();
}
void Menu::ErrorQuit()
{
     text(INVALID_MENU, 0, 1);
     text("Abort Beacon? ", 1, 0);
     while(true) {
         InputLine();       //Grab input:
         if (stricmp(LastCommand.c_str(), "yes") == 0)
         {
              abort();
              break;
         }
         else if (stricmp(LastCommand.c_str(), "no") == 0)
         {
              level = home;
              text(REVERT_MENU, 0, 2); 
              MainSwitchPanel();
              break;
         }
         else
         {
               text(RETRY_INPUT, 1, 0); 
         }
     }
}
void Menu::InputLine()
{
     std::cin >> LastCommand;
	 std::cin.sync();
}
unsigned short int Menu::StringToNumber(std::string Input)
{
	char letter;
	std::string combined;
	unsigned short int final_value = 0;
	for (/* Strings shouldn't be very long...*/unsigned short int index = 0; index < Input.length(); index++)
	{
		letter = Input.at(index);
		if (letter >= '0' && letter <= '9') {
			combined += letter;
		}
	}
	if (combined.length() > 0) {
		 std::istringstream string_handle(combined);
		 string_handle >> final_value;
	}
	return final_value;
}
void Menu::MainSetupPanel()
{
     text("Configure", 2, 1);
	 if (!setup_variables.empty() && SetupCompleted)
	 {
		text("Show", 2, 1);
	 }
	 text("Back", 2, 1);
	 text("Command: ", 0, 0);
	 while (true) {
		 InputLine();       //Grab input:
         if (stricmp(LastCommand.c_str(), "back") == 0)
         {
              text(REVERT_MENU, 1, 2); 
              level = home;
              MainSwitchPanel();
              break;
         }
         else if (stricmp(LastCommand.c_str(), "configure") == 0)
         {
			setuplevel = in;
			SetupCompleted = UHCSetup();
			text(SETUP_DONE, 1, 2);
			MainSwitchPanel();
			break;
		 }
		 else if (stricmp(LastCommand.c_str(), "show") == 0 && !setup_variables.empty() && SetupCompleted)
         {
			setuplevel = in;
			UHCShowSetup();
			MainSwitchPanel();
			break;
		 }
         else
         {
               text(RETRY_INPUT, 1, 0); 
         }
     }
}
bool Menu::UHCSetup()
{
	 bool GoodSetup = false;
	 unsigned short int temp_carry;
	 while (!GoodSetup)
	 {
		switch (setuplevel)
		{
			case in:
				text(HOSTS_IN, 3, 0);
				break;
			case out:
				text(HOSTS_OUT, 3, 0);
				break;
			case expire:
				text(HOSTS_EXPIRE, 3, 0);
		}
		InputLine();
		if (LastCommand.length() == 0 || LastCommand.length() > 2)
        {
            text(INPUT_LENGTH_INVALID, 2, 1);
			continue;
        }
		else
        {
			temp_carry = StringToNumber(LastCommand);
			if (temp_carry == 0)
			{
				 text(INPUT_VALUE_INVALID, 2, 1);
				continue;
			}
			else {
				switch (setuplevel)
				{
					case in:
						setup_variables["hosts_in"] = temp_carry;
						setuplevel = out;
						break;
					case out:
						setup_variables["hosts_out"] = temp_carry;
						setuplevel = expire;
						break;
					case expire:
						setup_variables["hosts_expire"] = temp_carry;
						GoodSetup = true;
				}
			}
		}
	 }
	 return GoodSetup;
}
void Menu::UHCShowSetup() {
	text(HOSTS_IN, 3, 0);
	text(NumberToString<unsigned short int>(setup_variables["hosts_in"]), 0, 1);
	text(HOSTS_OUT, 3, 0);
	text(NumberToString<unsigned short int>(setup_variables["hosts_out"]), 0, 1);
	text(HOSTS_EXPIRE, 3, 0);
	text(NumberToString<unsigned short int>(setup_variables["hosts_expire"]), 0, 1);
}
