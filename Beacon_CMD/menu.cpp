#include "menu.h"

Menu::Menu(MenuLevel StartCat)
{ 
    SetupCompleted = false;
    level = StartCat;
    Welcome(this);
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
void Menu::Welcome(Menu *sub)
{
     text("Welcome to Beacon Cache "VERSION"!", 0, 2);
     HangTime(2);
     if (sub->level != home)
     {
          ErrorQuit(this);
     }
     else
     {
         MainSwitchPanel(this);
     }
}
void Menu::text(string line, int tabs, int newline)
{
     string tab_it, new_it;
     for (int start = 0; start < tabs; start++)
     {
         tab_it += "\t";
     }
     for (int start2 = 0; start2 < newline; start2++)
     {
         new_it += "\r\n";
     }
     cout << tab_it + line + new_it;
}
void Menu::MainSwitchPanel(Menu *sub)
{
     if (sub->level == home)
     {
          text("Main Menu:", 1, 1);
          MainMenuPanel(this);
     }
     else if (sub->level == setup)
     {
          text("Setup Menu:", 1, 1);
          MainSetupPanel(this);
     }
     else if (sub->level == exec)
     {
          text("Run Menu:", 1, 1);
          MainExecPanel(this);
     }
     else
     {
          ErrorQuit(this);
          
     }
}
void Menu::MainMenuPanel(Menu *sub)
{
     //Prompt possible entries:
     if (sub->SetupCompleted)
     {
         text("Run", 2, 1);
     }
     text("Setup", 2, 1);
     text("Quit", 2, 1);
     text("Command: ", 0, 0);
     while(true) {
         InputLine(this);   //Grab input:
         if (stricmp(sub->LastCommand.c_str(), "Quit") == 0)
         {
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "Setup") == 0)
         {
              sub->level = setup;
              MainSwitchPanel(this);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "Run") == 0 && sub->SetupCompleted)
         {
              sub->level = exec;
              MainSwitchPanel(this);
              break;
         }
         else
         {
               text(RETRY_INPUT, 1, 0); 
         }
     }
}
void Menu::MainSetupPanel(Menu *sub)
{
     sub->SetupCompleted = true;
     text("GWC", 2, 1);
     text("UHC", 2, 1);
     text("UKHL", 2, 1);
     text("Back", 2, 1);
     text("Command: ", 0, 0);
     while(true) {
         InputLine(this);       //Grab input:
         if (stricmp(sub->LastCommand.c_str(), "Back") == 0)
         {
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "GWC") == 0)
         {
              text(INC_SECTION, 1, 1);
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "UHC") == 0)
         {
              text(INC_SECTION, 1, 1);
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "UKHL") == 0)
         {
              text(INC_SECTION, 1, 1);
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else
         {
               text(RETRY_INPUT, 1, 0); 
         }
     }
}
void Menu::MainExecPanel(Menu *sub)
{
     text(INC_SECTION, 2, 1);
     sub->level = home;
     MainSwitchPanel(this);
}
void Menu::ErrorQuit(Menu *sub)
{
     text(INVALID_MENU, 0, 1);
     text("Abort Beacon? ", 1, 0);
     while(true) {
         InputLine(this);       //Grab input:
         if (stricmp(sub->LastCommand.c_str(), "yes") == 0)
         {
              abort();
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "no") == 0)
         {
              sub->level = home;
              text(REVERT_MENU, 0, 2); 
              MainSwitchPanel(this);
              break;
         }
         else
         {
               text(RETRY_INPUT, 1, 0); 
         }
     }
}
void Menu::InputLine(Menu *sub)
{
     cin >> sub->LastCommand;
}
